<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\TopupPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPackageController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User
                && (bool) $user->getAttribute('is_admin'),
            403
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $packages = TopupPackage::with('game')
            ->whereHas('game', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('game_id')
            ->orderBy('price')
            ->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);

        $games = Game::where('is_active', true)
            ->orderBy('name')
            ->get();

        $package = new TopupPackage();

        return view(
            'admin.packages.create',
            compact('games', 'package')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'game_id' => [
                'required',
                'integer',
                Rule::exists('games', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('topup_packages', 'name')
                    ->where(fn ($query) => $query->where(
                        'game_id',
                        $request->input('game_id')
                    )),
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        TopupPackage::create([
            'game_id' => $validated['game_id'],
            'name' => $validated['name'],
            'quantity' => $validated['quantity'],
            'stock' => $validated['stock'],
            'price' => $validated['price'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket top up berhasil ditambahkan.');
    }

    public function edit(
        Request $request,
        TopupPackage $topupPackage
    ): View {
        $this->authorizeAdmin($request);

        abort_unless($topupPackage->game && $topupPackage->game->is_active, 404);

        $games = Game::where('is_active', true)
            ->orderBy('name')
            ->get();

        $package = $topupPackage;

        return view(
            'admin.packages.edit',
            compact('games', 'package')
        );
    }

    public function update(
        Request $request,
        TopupPackage $topupPackage
    ): RedirectResponse {
        $this->authorizeAdmin($request);

        abort_unless($topupPackage->game && $topupPackage->game->is_active, 404);

        $validated = $request->validate([
            'game_id' => [
                'required',
                'integer',
                Rule::exists('games', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('topup_packages', 'name')
                    ->where(fn ($query) => $query->where(
                        'game_id',
                        $request->input('game_id')
                    ))
                    ->ignore($topupPackage->id),
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:1'],
            'is_active' => ['required', 'boolean'],
        ]);

        $topupPackage->update([
            'game_id' => $validated['game_id'],
            'name' => $validated['name'],
            'quantity' => $validated['quantity'],
            'stock' => $validated['stock'],
            'price' => $validated['price'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket top up berhasil diperbarui.');
    }

    public function toggle(
        Request $request,
        TopupPackage $topupPackage
    ): RedirectResponse {
        $this->authorizeAdmin($request);

        abort_unless($topupPackage->game && $topupPackage->game->is_active, 404);

        $topupPackage->is_active = !$topupPackage->is_active;
        $topupPackage->save();

        $message = $topupPackage->is_active
            ? 'Paket berhasil diaktifkan.'
            : 'Paket berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.packages.index')
            ->with('success', $message);
    }
}
