# ZribaIQ (NexaQuiz)

A fast, offline-friendly quiz platform built with **Symfony 6.4**. Pick a topic, choose a difficulty and a number of questions, then play against a per-question timer with live scoring, coins, explanations and a session leaderboard.

No database and no external API are required: the question engine ships with a curated bank of **327 questions across 26 categories**, matched to the topic you type.

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Symfony](https://img.shields.io/badge/Symfony-6.4-000000?logo=symfony&logoColor=white)](https://symfony.com)
[![Docker](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker&logoColor=white)](https://www.docker.com)

---

## Features

- **Topic-based quizzes** — 26 categories (Science, Mathematics, World History, Technology, Geography, Sports, Music, Literature, Food, Languages, Economy, Philosophy, Biology, Physics, Chemistry, Religion, Space, Medicine, Environment, Video Games, Inventions, Animals, Politics, Psychology, Archaeology, Exploration, Famous Quotes) plus a general fallback.
- **Difficulty levels** — Easy, Medium and Hard filter the question pool.
- **Flexible length** — from 5 to 1000 questions; the pool is reshuffled and tiled when you ask for more than it contains.
- **Per-question timer** with a visual ring, configurable time limit.
- **Live scoring and coins** as you answer.
- **Explanations** for every answer in the results review.
- **Progress bar** and question counter.
- **Session-based leaderboard** — no account, no database, no tracking.
- **Custom dark editorial UI**, fully server-rendered with Twig and a small amount of vanilla JS.

---

## Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.1+ |
| Framework | Symfony 6.4 |
| Templates | Twig 3 |
| Frontend | Vanilla JS, CSS, SVG timer |
| State | Symfony session |
| Deployment | Docker, Fly.io (`fly.toml`) |

---

## How the question engine works

`QuizGeneratorService` loads a static bank of questions grouped by category. When a quiz is requested it:

1. matches the free-text topic to the closest category using keyword scoring,
2. filters the pool by difficulty,
3. shuffles and tiles it to reach the requested number of questions,
4. returns questions with options, the correct index and an explanation.

The quiz state (questions, current index, score, coins, answers) is kept in the Symfony session, so no persistence layer is needed. The trade-off is that the leaderboard is per session — swap the session storage for Doctrine if you need global rankings.

---

## Getting started

### Prerequisites

- PHP 8.1 or newer with `ctype` and `iconv`
- [Composer](https://getcomposer.org/)
- Optional: Symfony CLI

### Install

```bash
git clone https://github.com/mouhibbenzina/ZribaIQ.git
cd ZribaIQ
composer install
cp .env.example .env.local
```

Set an application secret in `.env.local`:

```env
APP_ENV=dev
APP_SECRET=change-me-to-a-random-32-character-string
```

### Run

```bash
symfony server:start
# or
php -S 127.0.0.1:8000 -t public/
```

Open **http://127.0.0.1:8000**.

---

## Routes

| Route | Method | Description |
|---|---|---|
| `/` | GET | Topic selection |
| `/quiz/generate` | POST | Build a quiz and store it in session (AJAX) |
| `/quiz/play` | GET | Quiz interface |
| `/quiz/submit` | POST | Submit answers and compute results |
| `/quiz/results` | GET | Score, review and explanations |
| `/leaderboard` | GET | Session leaderboard |

---

## Project structure

```text
ZribaIQ/
├── config/                  # Symfony configuration
├── public/
│   ├── css/app.css
│   ├── js/app.js
│   └── index.php
├── src/
│   ├── Controller/QuizController.php
│   ├── Service/QuizGeneratorService.php
│   └── Kernel.php
├── templates/
│   ├── base.html.twig
│   └── quiz/                # home, play, results, leaderboard
├── Dockerfile
├── fly.toml
└── composer.json
```

---

## Deployment

### Docker

```bash
docker build -t zribaiq .
docker run -p 8080:8080 -e APP_SECRET="$(openssl rand -hex 16)" zribaiq
```

The container serves the app on port `8080` with `APP_ENV=prod`.

### Fly.io

```bash
fly launch --no-deploy
fly secrets set APP_SECRET="$(openssl rand -hex 16)"
fly deploy
```

`fly.toml` exposes HTTP/HTTPS and health-checks `/`. Set `APP_SECRET` through secrets — never commit it.

### Traditional hosting

Point the web server document root to `public/`, run `composer install --no-dev --optimize-autoloader`, then `php bin/console cache:clear --env=prod`.

---

## Notes

- Content is a curated static bank, not a live AI service; answers and explanations should be reviewed before using this for graded assessments.
- The `ANTHROPIC_API_KEY` entry in older `.env` files is unused by the current engine and can be removed.
- Questions and explanations are in English.

---

## License

MIT
