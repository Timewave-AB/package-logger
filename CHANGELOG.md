# Changelog

## Unreleased

- Development tooling only: mutation tests with Infection. The package's code and requirements are unchanged.
- Development tooling only: the OTLP tests no longer fail when parallel test runs pick the same port. The package's code and requirements are unchanged.

## 0.7.2

- The text format no longer writes a deprecation warning on PHP 8.6 when the context holds an object; the line reads as before, except that an array that references itself prints one level more. A unit enum is now logged by its name, where it threw `ValueError` on PHP 8.4 and later.
- Development tooling only: newer Composer, PHP 8.3 and PHP 8.5 images for local development. The package's code and requirements are unchanged.
- Development tooling only: Renovate keeps each PHP image on its minor version and PHPUnit below 10, so the package stays tested on PHP 7.4.
- The README now says that only a span closed by its destructor writes a stderr line, and that a span still open at script end is lost if neither the script nor its shutdown functions queued a log record or span.

## 0.7.1

- `Span::toTraceparent()` builds the outgoing W3C `traceparent` header (`00-{traceId}-{spanId}-01`) from the current span, so consumers propagating trace-context no longer format it themselves.

## 0.7.0

- Standing context on `Logger`: a last constructor argument plus `addContext()`, `removeContext()` and `getContext()`, merged into every stdout line and OTLP log record.
- Nesting a logger and opening a span are now one act: `createChildSpan()` and `withChildSpan()` open a child span and carry a copy of the parent's standing context. Log context and span attributes are separate arguments.
- `createSpanLogger()` → `createChildSpan()` and `createSpanLoggerFromTraceparent()` → `createRootSpanFromTraceparent()`. The old names still work, delegate, and warn once per process with `E_USER_DEPRECATED`.
- A span that is never ended is now sent instead of dropped: the shutdown hook closes open spans before draining, and `Span::__destruct` closes one that dies mid-request. An explicit `OtlpSender::flushAll()` still only drains, so it never truncates a live span.
- **Breaking:** `LoggerInterface` declares the new methods, so anything implementing it directly must add them.

## 0.6.1
- Fixed non-stringeable value error.

## 0.6.0

- Declare `createSpanLoggerFromTraceparent()` on `LoggerInterface` so consumers type-hinted against the interface can call it.

## 0.5.0

- Link spans to an incoming W3C `traceparent` header via `Logger::createSpanLoggerFromTraceparent()` so PHP spans join the reverse-proxy's trace instead of a detached one.
- `Span` accepts an optional `traceId`; nested `createSpanLogger` spans now inherit their parent's trace-id.

## 0.4.0

- Correct OTLP span timestamps to sub-second precision and add a per-call OTLP stopwatch (warns over a 200 ms threshold).
- OTLP sending is always fire-and-forget — the queue drains at shutdown or via `OtlpSender::flushAll()`.
- **Breaking:** dropped the OTLP singleton; an `OtlpSender` must be constructed and injected explicitly.
- **Breaking:** renamed `CustomLogger` to `Logger` and extracted `OtlpLogRecord`.

## 0.3.0

- PHP 7.4 compatibility (`^7.4 || ^8.0`) and a Docker-based test workflow.

## 0.2.2

- Fixed span-logger config propagation (log level/format were passed by the wrong enum member).

## 0.2.1

- Fixed missing `otlpHttpHost` on `Span`.

## 0.2.0

- Added OpenTelemetry (OTLP) logging.

## 0.1.0

- Initial release: stdout logger with opinionated log levels and `text`/`json` formats.
