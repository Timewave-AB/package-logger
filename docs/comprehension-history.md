# Comprehension history

## 2026-12-24T08:02:00Z, PR #33 at 1a975ba

| Seat | Navigation | Locality | Shape | Self-sufficiency | Overall |
|---|---|---|---|---|---|
| Junior A | 8.5 | 7 | 7.5 | 7.5 | 7.5 |
| Mid A | 8.5 | 6 | 7 | 6 | 7 |
| Maintainability senior | 8.5 | 6 | 7 | 7 | 7 |
| Inherited architect | 8 | 6 | 6.5 | 7 | 7 |
| Mean | 8.38 | 6.25 | 7.00 | 6.88 | 7.13 |

Junior A, hardest first:

- Locality, Self-sufficiency: `src/Classes/OtlpSender.php:92` `flush`: four pieces of state across three methods, and the comment on re-entrant appends promises more than the finally block keeps
- Locality: `src/Classes/Span.php:125` `endAllOpen`: two static registries in two classes and the shutdown order
- Self-sufficiency: `src/Classes/Logger.php:202` `log`: array_filter drops falsy columns and an exception renders three ways
- Self-sufficiency: `src/Classes/OtlpSender.php:122` `send`: success needs one exact body and nothing says why
- Shape: `src/Classes/Span.php:32` `__construct`: context means span attributes here and log context elsewhere
- Shape: `src/Classes/OtlpSender.php:74` `http`: only enqueues

Mid A, hardest first:

- Locality, Self-sufficiency: `src/Classes/OtlpSender.php:113` `registerShutdownHook`: registered only on the first enqueue, so delivery of an unended span depends on it
- Locality, Self-sufficiency: `src/Classes/OtlpSender.php:92` `flush`: the finally block deregisters a sender that may still hold items
- Self-sufficiency: `src/Classes/Logger.php:202` `log`: falsy fields shift the text columns and exceptions render three ways
- Shape: `src/Classes/Span.php:32` `__construct`: context names span attributes
- Locality: `src/Classes/Span.php:93` `__destruct`: ends spans from out of sight through a static registry
- Self-sufficiency: `src/Classes/OtlpSender.php:122` `send`: unclear whether {} is also success
- Shape: `src/Classes/Logger.php:48` `__construct`: levels numbered backwards and mapped outside LogLevel

Maintainability senior, hardest first:

- Locality: `src/Classes/OtlpSender.php:74` `http`: two static registries, two classes and four ways a span gets closed
- Locality, Self-sufficiency: `src/Classes/OtlpSender.php:92` `flush`: the comment promises more than the method does
- Self-sufficiency: `src/Classes/Logger.php:202` `log`: array_filter carries an unstated rule
- Shape: `src/Classes/Span.php:16` `$context`: names two concepts
- Self-sufficiency: `src/Classes/OtlpSender.php:165` `send`: success check unexplained
- Locality: `src/Classes/Span.php:49` `__construct`: payload copied, so later writes to public properties are not sent
- Shape: `src/Classes/Logger.php:118` `createRootSpanFromTraceparent`: the root span usually has a parent

Inherited architect, would restructure first:

- Locality: `src/Classes/OtlpSender.php:56` `endSpansAndFlushAll`: shutdown and span lifetime spread over two classes that call each other
- Shape: `src/Classes/Logger.php:202` `log`: Logger holds 24 methods in alphabetical order, not grouped by concern
- Shape: `src/Classes/Span.php:16` `$context`: span attributes under the name of log context
- Shape: `src/Classes/OtlpSender.php:74` `http`: does no HTTP
- Self-sufficiency: `src/Classes/OtlpSender.php:99` `flush`: the comment overstates the guarantee
- Locality: `src/Classes/Span.php:87` `__construct`: does not register the shutdown hook
