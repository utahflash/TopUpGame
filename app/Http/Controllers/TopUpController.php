<?php

namespace App\Http\Controllers;

use App\Exceptions\MidtransException;
use App\Models\Game;
use App\Models\TopupOrder;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TopUpController extends Controller
{
    public function show(Game $game): View
    {
        abort_unless($game->is_active, 404);

        $packages = $game->topupPackages()
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('topup.show', compact('game', 'packages'));
    }

    public function store(Request $request, Game $game): RedirectResponse
    {
        abort_unless($game->is_active, 404);

        $validated = $request->validate([
            'game_user_id' => ['required', 'string', 'max:100'],
            'game_server_id' => ['nullable', 'string', 'max:100'],
            'topup_package_id' => [
                'required',
                'integer',
                Rule::exists('topup_packages', 'id')
                    ->where(fn ($query) => $query
                        ->where('game_id', $game->id)
                        ->where('is_active', true)),
            ],
        ]);

        $order = DB::transaction(function () use ($validated, $game): TopupOrder {
            $package = $game->topupPackages()
                ->where('is_active', true)
                ->lockForUpdate()
                ->findOrFail($validated['topup_package_id']);

            if ($package->stock < 1) {
                throw ValidationException::withMessages([
                    'topup_package_id' => 'Stok paket habis. Silakan pilih paket lain.',
                ]);
            }

            do {
                $orderCode = 'TU-'.now()->format('YmdHis').'-'.strtoupper(Str::random(10));
            } while (TopupOrder::where('order_code', $orderCode)->exists());

            $package->decrement('stock');

            return TopupOrder::create([
                'user_id' => Auth::id(),
                'order_code' => $orderCode,
                'game_id' => $game->id,
                'topup_package_id' => $package->id,
                'game_user_id' => $validated['game_user_id'],
                'game_server_id' => $validated['game_server_id'] ?? null,
                'package_name' => $package->name,
                'quantity' => $package->quantity,
                'total_price' => $package->price,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'stock_reserved' => true,
            ]);
        });

        if (! Auth::check()) {
            $guestOrderCodes = Session::get('topup_guest_order_codes', []);
            $guestOrderCodes[] = $order->order_code;

            Session::put(
                'topup_guest_order_codes',
                array_slice(array_values(array_unique($guestOrderCodes)), -20)
            );
        }

        return redirect()->route('topup.success', [
            'order' => $order->order_code,
        ]);
    }

    public function pay(
        string $order,
        MidtransService $midtrans
    ): RedirectResponse {
        $topupOrder = TopupOrder::where('order_code', $order)->firstOrFail();

        $this->ensureOrderAccess($topupOrder);

        abort_unless(
            in_array($topupOrder->payment_status, ['unpaid', 'pending'], true)
                && $topupOrder->status !== 'completed',
            409,
            'This order is not awaiting payment.'
        );

        try {
            $midtrans->createSnapTransaction($topupOrder);
        } catch (MidtransException $exception) {
            Log::warning('Unable to create a Midtrans Snap transaction.', [
                'order_code' => $topupOrder->order_code,
                'exception' => $exception::class,
            ]);

            return redirect()
                ->route('topup.success', ['order' => $topupOrder->order_code])
                ->with('payment_error', 'Pembayaran belum dapat dibuka. Silakan coba beberapa saat lagi.');
        }

        return redirect()
            ->route('topup.success', ['order' => $topupOrder->order_code])
            ->with('open_midtrans_snap', true);
    }

    public function success(string $order, MidtransService $midtrans): View
    {
        $topupOrder = TopupOrder::with('game')
            ->where('order_code', $order)
            ->firstOrFail();

        $this->ensureOrderAccess($topupOrder);

        return view('topup.success', [
            'order' => $topupOrder,
            'paymentClientKey' => config('services.midtrans.client_key'),
            'snapJsUrl' => config('services.midtrans.snap_js_url'),
            'midtransConfigured' => $midtrans->isConfigured(),
            'canPay' => in_array($topupOrder->payment_status, ['unpaid', 'pending'], true)
                && $topupOrder->status !== 'completed',
            'openMidtransSnap' => (bool) session('open_midtrans_snap', false),
        ]);
    }

    public function confirmPayment(string $order, MidtransService $midtrans): JsonResponse
    {
        $topupOrder = TopupOrder::where('order_code', $order)->firstOrFail();

        $this->ensureOrderAccess($topupOrder);

        abort_unless(filled($topupOrder->midtrans_snap_token), 409, 'Payment has not been started.');

        try {
            if ($topupOrder->payment_status !== 'paid') {
                $midtrans->syncTransactionStatus($topupOrder);
            }
        } catch (MidtransException $exception) {
            Log::warning('Unable to verify completed Midtrans payment.', [
                'order_code' => $topupOrder->order_code,
                'exception' => $exception::class,
            ]);
        }

        $topupOrder->refresh();

        if ($topupOrder->payment_status === 'paid') {
            session()->flash('payment_notice', 'Pembayaran berhasil! Pesananmu telah selesai.');
            session()->flash('payment_notice_type', 'success');
        } else {
            session()->flash(
                'payment_notice',
                'Kamu kembali ke beranda. Status pembayaran masih menunggu konfirmasi Midtrans; silakan cek riwayat pesanan.'
            );
            session()->flash('payment_notice_type', 'pending');
        }

        return response()->json([
            'redirect_url' => route('home'),
        ]);
    }

    public function status(string $order): JsonResponse
    {
        $topupOrder = TopupOrder::query()
            ->where('order_code', $order)
            ->firstOrFail();

        $this->ensureOrderAccess($topupOrder);

        return response()
            ->json([
                'status' => $topupOrder->status,
                'payment_status' => $topupOrder->payment_status,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    private function ensureOrderAccess(TopupOrder $topupOrder): void
    {
        if ($topupOrder->user_id !== null) {
            if (! Auth::check()) {
                abort(404);
            }

            if ((int) Auth::id() !== (int) $topupOrder->user_id) {
                abort(404);
            }
        } else {
            $guestOrderCodes = Session::get('topup_guest_order_codes', []);

            if (! in_array($topupOrder->order_code, $guestOrderCodes, true)) {
                abort(404);
            }
        }
    }
}
