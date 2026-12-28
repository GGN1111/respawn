<?php

use App\Models\Game;
use App\Models\GameLog;
use App\Models\User;

function validGameLog(array $overrides = []): array
{
    return array_merge([
        'game_title' => 'Outer Wilds',
        'date_played' => '2026-10-01',
        'status' => 'Completed',
        'rating' => 5,
        'review' => 'Worth every loop.',
        'tags' => 'space, mystery',
    ], $overrides);
}

test('a log is saved for the signed-in user', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->post('/log', validGameLog(['user_id' => User::factory()->create()->id]))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/log');

    $log = GameLog::sole();

    expect($log->user_id)->toBe($user->id)
        ->and($log->game_id)->toBeNull()
        ->and($log->game_title)->toBe('Outer Wilds')
        ->and($log->date_played->toDateString())->toBe('2026-10-01')
        ->and($log->status)->toBe('Completed')
        ->and($log->rating)->toBe(5)
        ->and($log->review)->toBe('Worth every loop.')
        ->and($log->tags)->toBe('space, mystery');
});

test('a log links to the published game with the same title', function () {
    $game = Game::factory()->create(['title' => 'Outer Wilds', 'status' => 'Published']);

    $this->actingAs(User::factory()->create(['role' => 'user']))
        ->post('/log', validGameLog());

    expect(GameLog::sole()->game_id)->toBe($game->id);
});

test('a log does not link to an unpublished game', function () {
    Game::factory()->create(['title' => 'Outer Wilds', 'status' => 'Draft']);

    $this->actingAs(User::factory()->create(['role' => 'user']))
        ->post('/log', validGameLog());

    expect(GameLog::sole()->game_id)->toBeNull();
});

test('an invalid log is not saved', function (string $field, mixed $value) {
    $this->actingAs(User::factory()->create(['role' => 'user']))
        ->post('/log', validGameLog([$field => $value]))
        ->assertSessionHasErrors($field);

    $this->assertDatabaseEmpty('game_logs');
})->with([
    'missing title' => ['game_title', ''],
    'invalid date' => ['date_played', 'not-a-date'],
    'unknown status' => ['status', 'Paused'],
    'no star selected' => ['rating', 0],
    'rating above five' => ['rating', 6],
]);

test('the log page shows only the signed-in user\'s logs with escaped reviews', function () {
    $user = User::factory()->create(['role' => 'user']);
    GameLog::factory()->for($user)->create(['game_title' => 'My Own Game', 'review' => '<script>alert(1)</script>']);
    GameLog::factory()->create(['game_title' => 'Someone Elses Game']);

    $this->actingAs($user)
        ->get('/log')
        ->assertOk()
        ->assertSee('My Own Game')
        ->assertSee('<script>alert(1)</script>')
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertDontSee('Someone Elses Game');
});

test('guests are redirected to login instead of saving a log', function () {
    $this->post('/log', validGameLog())->assertRedirect('/login');

    $this->assertDatabaseEmpty('game_logs');
});

test('admins are forbidden from saving a log', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->post('/log', validGameLog())
        ->assertForbidden();

    $this->assertDatabaseEmpty('game_logs');
});
