# Laravel Code Review Dashboard: Pull Request Review Sketch

A Laravel sketch: sign in with GitHub, fetch a pull request diff, and let a model score security, performance, and missing tests.

Write-up with honest limits: https://muhammadrauf.com/laravel-code-review-dashboard-pr-diff-score/

## Honest scope first

This is two controllers and one review service, not a finished code review dashboard. Socialite login, authenticated routes, and the diff fetch are the right skeleton. The rest needs building before any private repository is connected.

- Broad grant for a narrow job: login requests the classic repo OAuth scope, full access to public and private repositories the user can reach, while the code only reads one pull request diff. Prefer a GitHub App installed on selected repositories with pull requests read permission and short lived installation tokens.
- Encrypted at rest, according to a comment: the README advertises encrypted token storage, but the user model and migrations are not committed, so the cast exists only as a comment. Access and refresh tokens are stored with no expiry, rotation, revocation, or disconnect flow.
- First page graded as the book: the diff is silently cut to the first 3000 characters before the prompt. No file by file pass, no lockfile or binary skipping, no context, no statement of what was not reviewed. Missing tests are judged without seeing the existing suite.
- The diff talks back: pull request text is pasted into the prompt unfenced, so a comment in the change can instruct the reviewer to approve it. Private code is sent to a third party model with no secret scanning, redaction, retention policy, or per organisation opt in.
- Score without a rubric: no severity, confidence, file or line anchors, deduplication, or calibration. Mock mode, the default when the key variable is absent, scores every pull request 85 with LGTM summary. Malformed model JSON returns null unchecked, provider errors put the raw exception in the summary, hardcoded older model, no timeout, rate limit, or usage record.
- The dashboard is missing: no open pull request list, repository picker, history, trends, or webhook. Repository input is only required text interpolated into the API address. Welcome, dashboard, and result views, base controller, artisan, bootstrap, configuration, environment example, lockfile, and tests are absent. The front controller requires a bootstrap file that is not committed.
- The old README setup example contained key shaped values; they are removed here, and if any was ever real it must be revoked and rotated. The requirements document contains a backdating commit strategy. It was not followed: dates in the release and changelog are labelled honestly and nothing is backdated.

## What is in the code

- GitHub controller with Socialite redirect, callback, user creation, and login.
- Review controller with dashboard action, repository and pull request validation, diff fetch, and result view call.
- Review engine with mock mode, review prompt, JSON response format request, and exception path.
- Web routes for welcome, GitHub auth, and authenticated dashboard and review actions.

## Installation

The committed code cannot assemble until the missing Laravel shell, base controller, user model, migrations, views, and environment example are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Laravel-Code-Review-Dashboard.git
cd Laravel-Code-Review-Dashboard
composer install
```

Keep it local, and do not connect private repositories, until least privilege access, proven encrypted storage, whole diff coverage, and data boundaries exist.

## Configuration

Environment variable names referenced by the code and setup:

- `GITHUB_CLIENT_ID`
- `GITHUB_CLIENT_SECRET`
- `OPENAI_API_KEY`

No environment example or boot time validation is committed. An absent model key selects mock mode scoring every pull request 85. Use placeholders only in documentation, never a real secret or key.

## Testing

No test suite is committed. Before real use, add tests for OAuth scope, token encryption at rest, disconnect and revocation, diff truncation disclosure, prompt injection in pull request comments, secret redaction, mock exclusion, malformed model replies, and score stability.

Dependencies, Laravel, GitHub sign in, pull request fetching, and models were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell, base controller, user model with proven encrypted casts, migrations, views, environment example, lockfile, tests. Fail closed on missing keys, label mock in the interface.
2. GitHub App on selected repositories, pull requests read only, short lived tokens, disconnect, revocation, audit log.
3. Whole diff coverage file by file, skip lockfiles and binaries, state exclusions, pull test context.
4. Line anchored findings with severity and confidence, deterministic tools first, model explains and prioritises.
5. Prompt injection fencing, secret scanning and redaction, documented data retention, explicit repository opt in.
6. Score derived from a published rubric, schema validated output, timeouts, rate limits, usage records, provider errors in logs only.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Sample diffs only in issues and tests, never real secrets, keys, tokens, or private code.

## License

MIT, see [LICENSE](LICENSE).
