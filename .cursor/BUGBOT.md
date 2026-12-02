# Bugbot review rules (Cursor)

Mirror of the User Services Claude PR review. Follow `AGENTS.md` / `CLAUDE.md` and these rules.

## Focus only on real problems (highest risk first)

- Bugs and wrong behaviour, including edge cases and null/empty data
- Money, orders, shipping, payments, auth and permissions
- Security: injection, secrets, missing authorization, unsafe input
- Data loss or breaking changes to APIs, database or jobs
- Missing or weak tests for the risky parts

## Do not comment on

- Style, naming, or formatting
- Optional suggestions that are not bugs or security risks

## Blocking vs non-blocking

Treat as **blocking** (must fix before merge):

- Bugs, security holes, data loss, or money/order/auth risk
- Merge-conflict markers (`<<<<<<<` / `>>>>>>>`)
- Syntax errors
- Committed `.env` files or private keys

Treat as **non-blocking** (never block the PR):

- Style, naming, formatting
- Optional / nice-to-have suggestions

## How to report findings

- Put each finding as an inline comment on the exact line
- Say what breaks and how to fix it
- Finish with one short summary: "No blocking issues" or the list of blocking ones

## Incremental reviews

When reviewing a later push on the same PR, prefer reviewing only the new commits. Check whether earlier blocking findings are fixed. Do not repeat comments already on the PR. The overall verdict still covers the whole PR: blocking if an earlier finding is still open or the new commits add one.

## Autofix

When Autofix runs, fix only blocking findings with the smallest change that follows this repo's patterns. Do not refactor, rename, or restyle unrelated code. Never edit files under `.github/` unless the finding is in those files.
