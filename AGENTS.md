<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.3. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

## Preparing pull requests (AI copilots)

You, the AI copilot (Claude Code, Cursor or Codex), own the whole job from ticket to verified PR: understanding, tests, code, checks on dev, and the write-up. Work the way Kane's and Amit's PRs are done: real commands, real numbers, nothing claimed that was not run. The developer reads your result before asking for review; they should not have to redo your checks.

### 1. Understand the task
- Read `CONTEXT.md`, `ARCHITECTURE.md`, `INVARIANTS.md` and `KNOWN_ISSUES.md` at the repo root where they exist, and any `CLAUDE.md` in the folder you are changing.
- Read the VisionFlo ticket, its comments and any linked Slack thread or spec. Restate the goal in one sentence and list the acceptance criteria you will check.
- Read the code paths involved end to end before changing anything: route or page, controller or component, service, model, jobs, and related repos.
- If the goal, a business rule or a number is unclear, stop and ask the developer. Do not guess business rules.

### 2. Find the root cause (bugs)
- Reproduce the bug first: on dev or beta with a logged-in session, through the API, or in a failing test. Record the exact steps and what you saw.
- Explain the root cause in one or two sentences: which code path, which input, why it fails. A patch that hides the symptom is not a fix.
- Search earlier PRs, commits and reverts for the same symptom (`git log -S`, `git log --grep`, GitHub search). If it has been fixed before, find out why it came back.

### 3. Plan
- One ticket per PR. Branch `<ticket-id>-<short-slug>` from the working branch (`main` or `develop` / `develop-new` where that is the target). No long-lived `dev-<name>` branches, no syncing personal branches.
- Keep the diff small and focused. If the change needs more than one PR, say how you will split it.

### 4. Tests first
- For a bug, write a test that fails without the fix, run it to see it fail, then fix the code.
- For a feature, write tests for each acceptance criterion, including edge cases.
- Name each test after what it proves and use concrete values.
- This Laravel repo uses PHPUnit unit and feature tests under `tests/`.
- Cover edge cases that keep breaking: empty or null values, zero and very large quantities, auth and permission boundaries, mobile width where UI is involved.

### 5. Implement
- Follow the repo's existing patterns and the Boost guidelines above. No new libraries without a reason stated in the PR.
- Never put secrets, API keys or private config in client code, logs or the PR body. Server-only config stays on the server.
- Database changes go in migrations that can roll back. Do not edit production data from code.
- Remove debug code, `console.log`, `dd()`, commented-out experiments and test-only flags before you push.

### 6. Check your own work locally
- Run the full test suite for the areas you touched, plus lint and the build (for example `php artisan test`, `vendor/bin/pint --dirty`, `npm run build` where it applies). Fix every failure you caused.
- Read your own diff line by line as a reviewer would: naming, null handling, error paths, N+1 queries, missing indexes, timeouts on external calls.
- Re-run the bug's reproduction steps and confirm it is gone.

### 7. Verify on dev or beta
After the change is deployed to dev or beta, check the real behaviour yourself with a logged-in session:
- Pages: drive them with browser automation (Playwright). Walk the main flow and the edge cases from step 4. Take screenshots of the key states.
- APIs and jobs: call the endpoints or run the command, and report the real request, response and counts.
- If you cannot reach dev or beta, say so plainly in the PR and list what still needs checking. Never tick a check you did not run.

### 8. High-risk areas: always check when the diff touches them
- **Auth and permissions:** roles and access rules are unchanged unless the ticket asks for it.
- **Money and payments:** totals, rounding, failure and retry paths.
- **Config, env and caching:** artisan commands, queue workers and the scheduler still boot.
- **Data integrity:** migrations are reversible; no accidental data loss.

### 9. Write the PR
- Fill in every section of `.github/pull_request_template.md` in plain words: summary and root cause, named tests, exact commands with real results, the verification with numbers and screenshots, risk (Low / Medium / High) with rollback, and the repeat check.
- Link the VisionFlo ticket. Keep the title short and specific; never "Dev <name>" or "updates".

### 10. Review and after merge
- Request review from a teammate. Do not merge your own PR.
- Treat review-bot findings (Cursor Bugbot) as claims to verify: fix what is real, explain what is not. Re-run with a PR comment: `cursor review` or `bugbot run`.
- After release, re-check the change on production the same way as step 7 and post the result in the ticket. If something broke, say so straight away and fix it with a test that stops it coming back.

### 11. Keep the context files current (same PR, no separate task)
- Fixed a bug that happened before, or one worth remembering? Add or update its row in `KNOWN_ISSUES.md`: symptom, root cause, fix, and the guard test.
- Changed a business rule, a money field, or a cross-service call? Update `INVARIANTS.md` or `ARCHITECTURE.md` in the same PR.
- New business term in the ticket? Add it to `CONTEXT.md`.
- Keep each file short. Delete entries that are no longer true.
