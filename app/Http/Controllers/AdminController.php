<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Alignment;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class AdminController extends Controller
{
    private function gameRules(?int $ignoreId = null): array
    {
        return [
            'title'       => ['required', 'string', 'min:2', 'max:255', Rule::unique('games', 'title')->ignore($ignoreId)],
            'developer'   => ['required', 'string', 'min:2', 'max:255'],
            'year'        => ['required', 'integer', 'min:1970', 'max:' . (date('Y') + 1)],
            'status'      => ['required', Rule::in(['Published', 'Pending Review', 'Draft'])],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    private function gameMessages(): array
    {
        return [
            'title.required'       => 'Please enter the game title.',
            'title.unique'         => 'A game with this title already exists (it may be in the trash).',
            'year.min'             => 'Release year cannot be earlier than 1970.',
            'category_id.required' => 'Please choose a category.',
            'category_id.exists'   => 'The selected category is invalid.',
        ];
    }

    public function analytics()
    {
        $stats = [
            'total_users'          => User::count(),
            'total_games'          => Game::count(),
            'total_reviews'        => 8765,
            'total_logs_this_week' => 143,
            'avg_site_rating'      => 4.2,
            'top_genre'            => Category::withCount('games')->orderByDesc('games_count')->value('name') ?? 'N/A',
        ];

        $topGames = [
            ['title' => 'Elden Ring',              'logs' => 412, 'rating' => 4.6],
            ['title' => "Baldur's Gate 3",         'logs' => 389, 'rating' => 4.9],
            ['title' => 'Hades II',                'logs' => 301, 'rating' => 4.5],
            ['title' => 'Cyberpunk 2077',          'logs' => 276, 'rating' => 4.2],
            ['title' => 'Hollow Knight: Silksong', 'logs' => 258, 'rating' => 4.8],
        ];

        return view('admin.analytics', compact('stats', 'topGames'));
    }

    public function index()
    {
        $games = Game::with('category')->latest()->paginate(10);
        $trashedCount = Game::onlyTrashed()->count();

        return view('admin.manage-games', compact('games', 'trashedCount'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.create-game', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->gameRules(), $this->gameMessages());
        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $this->saveWatermarkedImage($request->file('cover_image'));
        }

        Game::create($validated);

        return redirect()
            ->route('admin.manage-games')
            ->with('success', "\"{$validated['title']}\" was added successfully.");
    }

    public function edit(Game $game)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.edit-game', compact('game', 'categories'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate($this->gameRules($game->id), $this->gameMessages());
        $validated['slug'] = Str::slug($validated['title']);

        $oldImage = null;
        $newImage = null;

        if ($request->hasFile('cover_image')) {
            $newImage = $this->saveWatermarkedImage($request->file('cover_image'));
            $oldImage = $game->cover_image;
            $validated['cover_image'] = $newImage;
        } else {
            unset($validated['cover_image']); 
        }

        try {
            $game->update($validated);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            throw $e;
        }

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.manage-games')
            ->with('success', "\"{$game->title}\" was updated successfully.");
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()
            ->route('admin.manage-games')
            ->with('success', "\"{$game->title}\" was moved to the trash.");
    }

    public function trashedGames()
    {
        $games = Game::onlyTrashed()->with('category')->latest('deleted_at')->paginate(10);

        return view('admin.trash-games', compact('games'));
    }

    public function restoreGame(Game $game)
    {
        $game->restore();

        return redirect()
            ->route('admin.manage-games.trash')
            ->with('success', "\"{$game->title}\" was restored.");
    }

    public function forceDeleteGame(Game $game)
    {
        if (! $game->trashed()) {
            return redirect()
                ->route('admin.manage-games')
                ->with('error', 'Only games in the trash can be permanently deleted.');
        }

        $title = $game->title;
        $coverImage = $game->cover_image;

        $game->forceDelete();

        if ($coverImage) {
            Storage::disk('public')->delete($coverImage);
        }

        return redirect()
            ->route('admin.manage-games.trash')
            ->with('success', "\"{$title}\" was permanently deleted.");
    }

    public function manageUsers()
    {
        $users = [
            ['id' => 1, 'username' => 'kaelen_plays',   'email' => 'kaelen@example.com',   'role' => 'Admin',  'joined' => '2023-01-12'],
            ['id' => 2, 'username' => 'nightowl_dev',   'email' => 'nightowl@example.com', 'role' => 'User',   'joined' => '2023-03-05'],
            ['id' => 3, 'username' => 'pixel.jade',     'email' => 'jade@example.com',     'role' => 'User',   'joined' => '2023-06-18'],
            ['id' => 4, 'username' => 'ctrl_altdefeat', 'email' => 'ctrl@example.com',     'role' => 'Banned', 'joined' => '2024-02-27'],
            ['id' => 5, 'username' => 'ashen.wanderer', 'email' => 'ashen@example.com',    'role' => 'User',   'joined' => '2024-08-09'],
        ];

        return view('admin.manage-users', compact('users'));
    }

    
    private function saveWatermarkedImage(UploadedFile $file): string
    {
        $image = Image::decode($file);
        $image->scaleDown(width: 600); // only shrinks, never enlarges

        $watermarkPath = public_path('images/watermark.png');
        if (! is_file($watermarkPath)) {
            throw new \RuntimeException('Watermark not found: public/images/watermark.png');
        }

        $watermark = Image::decode($watermarkPath);
        $watermark->scaleDown(width: min(180, max(1, (int) ($image->width() * 0.25))));

        $image->insert($watermark, 12, 12, Alignment::BOTTOM_RIGHT, 0.55);

        $path = 'covers/' . Str::uuid() . '.webp';
        $encoded = $image->encodeUsingFormat(Format::WEBP, quality: 80);

        if (! Storage::disk('public')->put($path, (string) $encoded)) {
            throw new \RuntimeException('Failed to save image.');
        }

        return $path;
    }
}