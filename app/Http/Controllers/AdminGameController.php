<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\TopupOrder;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminGameController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user instanceof User && (bool) $user->getAttribute('is_admin'),
            403
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $query = Game::withCount('topupPackages');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $status = $request->string('status')->toString();

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $games = $query->latest()->paginate(10)->withQueryString();

        $totalGames = Game::count();
        $activeGames = Game::where('is_active', true)->count();
        $inactiveGames = Game::where('is_active', false)->count();

        return view('admin.games.index', compact(
            'games',
            'totalGames',
            'activeGames',
            'inactiveGames'
        ));
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.games.form', [
            'game' => null,
            'pageTitle' => 'Tambah Game',
            'pageDescription' => 'Tambahkan game baru ke dalam katalog TopUpZone.',
            'formAction' => route('admin.games.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:games,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'theme' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama game wajib diisi.',
            'slug.required' => 'Slug game wajib diisi.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'slug.unique' => 'Slug tersebut sudah digunakan oleh game lain.',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_active'] = $request->boolean('is_active');

        Game::create($validated);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Request $request, Game $game): View
    {
        $this->authorizeAdmin($request);

        return view('admin.games.form', [
            'game' => $game,
            'pageTitle' => 'Edit Game',
            'pageDescription' => 'Perbarui informasi game yang tersedia di TopUpZone.',
            'formAction' => route('admin.games.update', $game),
            'formMethod' => 'PUT',
        ]);
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('games', 'slug')->ignore($game->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'theme' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama game wajib diisi.',
            'slug.required' => 'Slug game wajib diisi.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'slug.unique' => 'Slug tersebut sudah digunakan oleh game lain.',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_active'] = $request->boolean('is_active');

        $game->update($validated);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }

    public function toggle(Request $request, Game $game): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $game->update([
            'is_active' => !$game->is_active,
        ]);

        return redirect()
            ->route('admin.games.index')
            ->with(
                'success',
                $game->is_active
                    ? 'Game berhasil diaktifkan.'
                    : 'Game berhasil dinonaktifkan.'
            );
    }

    public function destroy(Request $request, Game $game): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $hasPackages = $game->topupPackages()->exists();
        $hasOrders = TopupOrder::where('game_id', $game->id)->exists();

        if ($hasPackages || $hasOrders) {
            return redirect()
                ->route('admin.games.index')
                ->with(
                    'error',
                    'Game tidak dapat dihapus karena masih memiliki paket atau riwayat pesanan. Nonaktifkan game sebagai gantinya.'
                );
        }

        $game->delete();

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game berhasil dihapus.');
    }
}
