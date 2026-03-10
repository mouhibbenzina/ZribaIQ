# ⚡ QuizAI — Symfony + Claude AI Quiz App

A dynamic quiz application built with **Symfony 6.4** and powered by **Claude AI** (Anthropic) for generating fresh, intelligent quiz questions on any topic.

---

## ✨ Features

- 🤖 **AI-generated questions** — Claude AI creates unique questions on any topic you enter
- 🎯 **Difficulty levels** — Easy, Medium, Hard
- 📊 **Live scoring** with instant feedback and explanations
- 🎨 **Beautiful dark UI** — Bold editorial design
- ⚡ **No database needed** — Sessions handle state

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.1+, Symfony 6.4 |
| AI | Claude (claude-sonnet-4) via Anthropic API |
| Frontend | Twig, Vanilla JS, CSS |
| CI/CD | GitHub Actions |

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.1 or higher
- [Composer](https://getcomposer.org/)
- An [Anthropic API key](https://console.anthropic.com) (free to start)

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/symfony-quiz.git
cd symfony-quiz
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.local.example .env.local
```

Edit `.env.local` and fill in your values:

```env
APP_ENV=dev
APP_SECRET=your-random-32-character-string-here
ANTHROPIC_API_KEY=sk-ant-your-key-here
```

> 💡 Get your free API key at [console.anthropic.com](https://console.anthropic.com)

### 4. Start the development server

```bash
# Option A: Using Symfony CLI (recommended)
symfony server:start

# Option B: Using PHP built-in server
php -S localhost:8000 -t public/
```

### 5. Open your browser

Visit: **http://localhost:8000**

---

## 📁 Project Structure

```
symfony-quiz/
├── .github/
│   └── workflows/
│       └── ci.yml              # GitHub Actions CI
├── config/
│   ├── packages/
│   │   ├── framework.yaml
│   │   └── twig.yaml
│   ├── bundles.php
│   ├── routes.yaml
│   └── services.yaml
├── public/
│   ├── css/app.css             # Main stylesheet
│   ├── js/app.js               # Main JavaScript
│   └── index.php               # Entry point
├── src/
│   ├── Controller/
│   │   └── QuizController.php  # All routes & logic
│   ├── Service/
│   │   └── QuizGeneratorService.php  # Claude AI integration
│   └── Kernel.php
├── templates/
│   ├── base.html.twig          # Base layout
│   └── quiz/
│       ├── home.html.twig      # Topic selection
│       ├── play.html.twig      # Quiz interface
│       └── results.html.twig   # Score & review
├── .env                        # Default env vars
├── .env.local.example          # Template for local config
├── .gitignore
├── composer.json
└── README.md
```

---

## 🌐 Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/` | GET | Home — topic selection |
| `/quiz/generate` | POST | Generate AI questions (AJAX) |
| `/quiz/play` | GET | Quiz interface |
| `/quiz/submit` | POST | Submit answers (AJAX) |
| `/quiz/results` | GET | View results & review |

---

## 🚢 Deployment

### Deploy to a VPS / Shared Hosting

```bash
# Set production environment
APP_ENV=prod
APP_SECRET=strong-random-secret
ANTHROPIC_API_KEY=your-key

# Install production dependencies
composer install --no-dev --optimize-autoloader

# Clear and warm up cache
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
```

Point your web server's document root to the `/public` directory.

### GitHub Actions CI

The included `.github/workflows/ci.yml` automatically:
- Validates `composer.json`
- Installs dependencies
- Lints Twig templates
- Lints YAML config files

...on every push to `main` or `develop`.

---

## 🔑 Environment Variables

| Variable | Description | Required |
|----------|-------------|----------|
| `APP_ENV` | `dev` or `prod` | ✅ |
| `APP_SECRET` | Random 32+ char string | ✅ |
| `ANTHROPIC_API_KEY` | Your Claude API key | ✅ |

> ⚠️ **Never commit `.env.local`** — it's in `.gitignore`. Use GitHub Secrets for CI environments.

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

MIT License — feel free to use this project however you like!
"# ZribaIQ" 
