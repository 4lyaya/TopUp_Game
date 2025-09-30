<?php

namespace App\Http\Controllers\Admin;

use App\Models\Game;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:games',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = $request->only(['name', 'slug', 'description']);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('games', 'public');
        }

        Game::create($data);

        return redirect()->route('admin.games.index')->with('success', 'Game created.');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:games,slug,' . $game->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = $request->only(['name', 'slug', 'description']);

        if ($request->hasFile('icon')) {
            // Hapus icon lama jika ada
            if ($game->icon) {
                Storage::disk('public')->delete($game->icon);
            }
            $data['icon'] = $request->file('icon')->store('games', 'public');
        }

        $game->update($data);

        return redirect()->route('admin.games.index')->with('success', 'Game updated.');
    }

    public function destroy(Game $game)
    {
        if ($game->icon) {
            Storage::disk('public')->delete($game->icon);
        }
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game deleted.');
    }
}