<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateScrimRequest;
use App\Models\Scrim;
use App\Models\Game;

class ScrimController extends Controller
{
    public function index()
    {
        $scrims = Scrim::with('game')
            ->withCount('registrations')
            ->latest()
            ->get();

        return view('scrims.index', compact('scrims'));
    }

    public function create()
    {
        $games = Game::all();
        return view('scrims.create', compact('games'));
    }

    public function store(CreateScrimRequest $request)
    {
        Scrim::create($request->validated());

        return redirect()->route('scrims.index')->with('success', 'Scrim created successfully.');
    }

    public function show(Scrim $scrim)
    {
        $scrim->load('game', 'registrations.team.user');
        return view('scrims.show', compact('scrim'));
    }

    public function edit(Scrim $scrim)
    {
        $games = Game::all();
        return view('scrims.edit', compact('scrim', 'games'));
    }

    public function update(CreateScrimRequest $request, Scrim $scrim)
    {
        $scrim->update($request->validated());

        return redirect()->route('scrims.index')->with('success', 'Scrim updated successfully.');
    }

    public function destroy(Scrim $scrim)
    {
        $scrim->delete();

        return redirect()->route('scrims.index')->with('success', 'Scrim deleted successfully.');
    }
}
