# Respawn

A web app for browsing, logging and rating the games you play, built with Laravel.

## Features

**Everyone**
- Browse the catalogue of published games

**Signed-in users**
- View game pages
- Log a game with the date played, status, star rating, review and tags
- See their own log history on the Log page

**Admins**
- Add and edit games, with cover images that are resized and watermarked automatically
- Move games to the trash, restore them, or delete them permanently
- View an analytics page

## Tech stack

- PHP 8.4+ and Laravel 13
- SQLite by default
- Blade, Tailwind CSS and Vite
- Intervention Image for cover processing
- Pest for tests

## Getting started

You need PHP 8.4.1 or newer with the GD and SQLite extensions, Composer, and Node.js.

```bash
git clone https://github.com/GGN1111/respawn.git
cd respawn
composer run setup
php artisan db:seed
php artisan storage:link
php artisan serve
```

Then open http://localhost:8000.

`composer run setup` installs the dependencies, creates `.env`, runs the migrations and builds the frontend. `php artisan db:seed` adds 100 sample games and a local admin account:

| Email | Password |
| --- | --- |
| `admin@respawn.test` | `password` |

This account is for local development only. Do not seed it on a public server.

New accounts created through the Register page are regular users. Logging games is only available to regular users, not admins.

## Running the tests

```bash
php artisan test
```

## Current limitations

Some screens still show sample data:

- The public profile page
- Ratings and reviews on the home and game pages
- The admin user list, and most figures on the analytics page
