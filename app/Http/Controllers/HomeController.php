<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $sort = $request->query('sort', 'name_asc');

        if (! in_array($sort, ['name_asc', 'name_desc'], true)) {
            $sort = 'name_asc';
        }

        $games = Game::query()
            ->where('is_active', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere(
                            'description',
                            'like',
                            '%'.$search.'%'
                        );
                });
            })
            ->when(
                $sort === 'name_desc',
                fn ($query) => $query->orderByDesc('name'),
                fn ($query) => $query->orderBy('name')
            )
            ->get();

        return view('home', compact('games', 'search', 'sort'));
    }
}
