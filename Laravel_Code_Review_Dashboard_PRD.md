# Product Requirements Document (PRD)

**Project Title:** Laravel Code Review Dashboard
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Engineering Managers, Lead Developers.

## 1. Executive Summary & Objective
The "Laravel Code Review Dashboard" connects to a user's GitHub account via OAuth. It pulls in open Pull Requests for a selected repository, analyzes the code diffs using an LLM, and displays a dashboard of AI-generated code quality scores, potential security vulnerabilities, and suggested refactors.

## 2. Core Features & Capabilities
- **Socialite Authentication:** Uses Laravel Socialite for seamless GitHub OAuth login.
- **GitHub API Integration:** Fetches PR diffs using Laravel's HTTP Client.
- **AI Analysis Engine:** Passes the diff to the LLM to identify edge cases, missing tests, or O(n^2) performance issues.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** API Aggregation & Dashboarding.
- **Dependencies:** `laravel/socialite`, `openai-php/client`.

### 3.1 Required Directory Structure
```text
Laravel_Code_Review_Dashboard/
├── Laravel_Code_Review_Dashboard_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Controllers/GitHubController.php
│   ├── Http/Controllers/ReviewController.php
│   └── Services/ReviewEngine.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "DevOps / Code Quality" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Start Laravel Code Review Dashboard`.
  - **Commit 2:** Message: `Implement GitHub OAuth via Laravel Socialite`.
  - **Commit 3:** Message: `Add PR fetching and AI review engine`.

## 5. Security & Edge Cases
- **Token Security:** Storing GitHub OAuth tokens in the database requires encryption. Laravel's built-in Model Encryption (`protected $casts = ['github_token' => 'encrypted'];`) MUST be used to prevent lateral credential theft if the database is compromised.
