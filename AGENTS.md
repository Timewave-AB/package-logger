# Working rules for package-logger

- The plan is `todo.md`, and the branch of a chunk that ships a plan item is `item-<ID>`. A chunk that ships a Jira ticket takes its scope from the ticket, and its branch is the ticket's key.
- Run PHP and Composer only in containers, as the README's "Local development" says.
- Run the mutation tests on a branch's changed lines with `run-heavy mutate-changes --prefix 'shift; common="$(git rev-parse --path-format=absolute --git-common-dir)"; docker compose run --rm -T -v "$common:$common" infection'`. `shift` drops the `vendor/bin/infection` that `mutate-changes` passes, since the image's entrypoint runs Infection.
- The package supports PHP 7.4 and every later version. CI tests 7.4 and 8.4; run `phpunit-8.3` and `phpunit-8.5` locally too.
- This repository is public. Write nothing about Timewave's customers, hosts or unfixed security holes in it.
- Nothing moves a Jira ticket when a pull request merges here. A person moves it.

## Project principles

None yet.

## Decisions

None yet.

## Scoring run

- `{language}`: PHP
- `{kind}`: a library without runtime dependencies other than PHP's cURL extension for OTLP: a logger that writes to stdout and sends logs and spans over OTLP
- `{domain}`: structured logging and trace correlation in PHP applications
- `{domain docs}`: the README
- `{3am question}`: a service's logs stop reaching stdout or the collector, or logging blocks or crashes the service
