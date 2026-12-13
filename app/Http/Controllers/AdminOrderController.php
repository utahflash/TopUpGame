<?php

namespace App\Http\Controllers;

use App\Models\TopupOrder;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && (bool) $user->getAttribute('is_admin'),
            403
        );

        $orders = TopupOrder::with(['game', 'package'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function status(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && (bool) $user->getAttribute('is_admin'),
            403
        );

        $orders = TopupOrder::query()
            ->latest()
            ->paginate(10, ['order_code', 'status', 'payment_status']);

        return response()
            ->json([
                'orders' => $orders->getCollection()
                    ->map(fn (TopupOrder $order): array => [
                        'order_code' => $order->order_code,
                        'status' => $order->status,
                        'payment_status' => $order->payment_status,
                    ])
                    ->values(),
            ])
            ->header('Cache-Control', 'private, no-store');
    }
}
