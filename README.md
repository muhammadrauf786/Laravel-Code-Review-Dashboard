# Laravel Code Review Dashboard

A DevOps/Code Quality SaaS that connects to a user's GitHub account to provide automated, AI-driven code reviews for open Pull Requests. The dashboard fetches the diff, analyzes it for potential security vulnerabilities, performance issues, and missing tests, and delivers an actionable review score.

## Features
- **Socialite Authentication:** Seamless GitHub OAuth login via Laravel Socialite.
- **Diff Parsing:** Interacts with the GitHub API to pull the raw diff of active Pull Requests.
- **AI Review Engine:** An LLM acts as a Senior Staff Engineer, pointing out architectural flaws, `O(n^2)` performance bottlenecks, or security edge cases.
- **Encrypted Tokens:** Employs Laravel's model casting (`encrypted`) to securely store GitHub OAuth tokens at rest.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy the environment file and generate the key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Set your API Keys in `.env`:
   ```text
   GITHUB_CLIENT_ID=...
   GITHUB_CLIENT_SECRET=...
   OPENAI_API_KEY=sk-...
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```
