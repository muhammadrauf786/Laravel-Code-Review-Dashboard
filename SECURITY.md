# Security Policy

Supported version: v0.1.0, the initial public release.

Login requests the broad repo OAuth scope while the code only reads one diff, token encryption exists only as a comment because the user model and migrations are missing, refresh tokens are stored with no revocation, diffs are silently truncated to 3000 characters, pull request text can steer the reviewer prompt, private code is sent to a third party model unredacted, and mock mode scores every pull request 85. Do not connect private repositories until least privilege access, proven encrypted storage, whole diff coverage, and data boundaries are built.

Report vulnerabilities through the repository issue tracker, or contact the maintainer through https://muhammadrauf.com/ai-solutions/ for sensitive reports. Never post real secrets, keys, tokens, or private code in an issue.
