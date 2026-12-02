<!-- Your AI copilot (Claude Code, Cursor or Codex) writes this whole description and does the checks in it.
     Model: Kane's and Amit's PRs. Real commands, real numbers, nothing claimed that was not run. -->

## Ticket
<!-- VisionFlo task id and title -->

## Summary
<!-- What changed and why, in a few plain bullets. For a bug: the root cause, not just the patch. -->

## Tests
<!-- Name each new or changed test and what it proves, with concrete values.
     Example: `OrderPayloadReaderTest`: the coupon case reads 171.38 (150 + 12.38 + 9.00 with a 10.00 coupon). -->
- New or changed tests:
- How many fail without the change:

## How to test
<!-- The exact commands, copy-pasteable, and the result. -->
    <command>
- Result: <N tests, M assertions, all pass>

## Verification on dev/beta
<!-- After the dev deploy, the copilot checks the real behaviour with a logged-in session:
     browser automation (Playwright) or the dev API. Report what it saw, with numbers.
     Example: "the :35 run touched 43 conversations: 38 unchanged, 5 processed, failed 0". -->
- Environment, URL or endpoint:
- What was checked and what it showed:
- Screenshot or response:

## Risk and rollback
<!-- Low / Medium / High, what it touches (pricing, checkout, product sync, tracking, config), how to undo it. -->

## Repeat check
<!-- If this bug came back, link the earlier fix and name the test that now stops it. Otherwise: not a repeat. -->
