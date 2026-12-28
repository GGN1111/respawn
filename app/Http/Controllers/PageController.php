<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Newest 6 published games, with their category loaded in one extra query
        $popular = Game::with('category')->published()->latest()->take(6)->get();

        return view('home', compact('popular'));
    }

    public function browse()
    {
        $games = Game::with('category')->published()->latest()->paginate(18);

        return view('browse', compact('games'));
    }

    public function game(string $slug)
    {
        // Real game if the slug exists and is published, otherwise null (old static fallback)
        $game = Game::with('category')->published()->where('slug', $slug)->first();

        $gameTitle = $game?->title ?? ucwords(str_replace('-', ' ', $slug));

        return view('game', compact('slug', 'gameTitle', 'game'));
    }

    public function profile()
    {
        return view('profile');
    }

    public function log(Request $request)
    {
        $gameTitles = Game::published()->orderBy('title')->pluck('title');
        $logs = $request->user()->gameLogs()->latest('date_played')->latest('id')->paginate(10);

        return view('log', compact('gameTitles', 'logs'));
    }

    public function hi()
    {
        $kahitano = 'hi you are a user';

        return view('hi', ['kahitano' => $kahitano]);
    }

    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'game_title' => 'required|string|max:255',
            'date_played' => 'required|date',
            'status' => 'required|in:Completed,Playing,Abandoned,Backlog',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:2000',
            'tags' => 'nullable|string|max:255',
        ]);

        // Link the log to the catalogue when the title matches a published game
        $validated['game_id'] = Game::published()->where('title', $validated['game_title'])->value('id');

        $request->user()->gameLogs()->create($validated);

        return redirect()
            ->route('log')
            ->with('success', "Your log for \"{$validated['game_title']}\" was saved.");
    }
}
