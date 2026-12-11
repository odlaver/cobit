# COBIT

A one-on-one quiz duel web app for students of the Computer Science Department at Universitas Lampung. Players ban and pick courses, then answer timed rounds. The interface is in Indonesian.

## Features

- Challenge another student or join a room by code
- Course draft with bans and picks before each round
- Rounds of 10 questions, 20 seconds per question
- Points, tiers (Noob, Pro, Hacker, God) and a leaderboard
- Admin and teaching assistant pages for courses, materials, questions and rooms
- Optional question generation through the Groq API

## Requirements

PHP 8.3 or newer, Composer, Node.js with npm, PostgreSQL.

## Run locally

1. Create a PostgreSQL database named `cobit`.
2. Copy `.env.example` to `.env` and adjust the database settings.
3. Install, migrate, seed and start:

```
composer setup
php artisan db:seed
php artisan storage:link
composer dev
```

The seeder adds the curriculum, a question bank and sample accounts (see `database/seeders/DatabaseSeeder.php`). Change their passwords before putting the app online. Set `GROQ_API_KEY` in `.env` to enable question generation.

Tests run on in-memory SQLite with `composer test`.

## Built with

Laravel 13, Hotwire (Turbo and Stimulus), Tailwind CSS 4, Vite, PostgreSQL.
