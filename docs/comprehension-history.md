# Comprehension history

## 2026-12-24T02:47:12Z, PR #32 at e59a0ae

| Seat | Navigation | Locality | Shape | Self-sufficiency | Overall |
|---|---|---|---|---|---|
| Junior A | 9 | 7 | 8 | 7 | 7.5 |
| Mid A | 8.5 | 6.5 | 7.5 | 6.5 | 7 |
| Maintainability senior | 8.5 | 6.5 | 7 | 7 | 7 |
| Inherited architect | 8.5 | 6.5 | 6.5 | 7 | 7 |
| Mean | 8.63 | 6.63 | 7.25 | 6.88 | 7.13 |

Junior A, hardest first:

- Locality, Overall: `src/Classes/OtlpSender.php:113` `registerShutdownHook`: the hook is registered only by the first enqueue, so an unended span can be lost
- Locality, Overall: `src/Classes/OtlpSender.php:92` `flush`: queue, flag and static registry held at once; the comment promises more than the code does
- Self-sufficiency: `src/Classes/OtlpSender.php:122` `send`: success is an exact body match that the comment does not explain
- Self-sufficiency, Overall: `src/Classes/Logger.php:202` `log`: one context and exception rendered three ways, with no comment on how they differ
- Shape: `src/Classes/Span.php:32` `__construct`: `$context` means span attributes, not log context

Mid A, hardest first:

- Locality, Self-sufficiency, Overall: `src/Classes/OtlpSender.php:113` `registerShutdownHook`: the shutdown guarantee relies on an earlier enqueue, written nowhere
- Locality, Overall: `src/Classes/OtlpSender.php:92` `flush`: a re-entrant append stays queued while its sender leaves the registry
- Self-sufficiency, Overall: `src/Classes/Logger.php:202` `log`: an unmarked `array_filter` drops a falsy message
- Self-sufficiency: `src/Classes/Logger.php:291` `toJson`: the exception appears to be written as an empty object
- Shape: `src/Classes/Span.php:32` `__construct`: `$context` means span attributes
- Shape: `src/Classes/OtlpSender.php:74` `http`: it only enqueues
- Locality: `src/Classes/Logger.php:76` `copyWith`: the child is rebuilt through seven positional arguments

Maintainability senior, hardest first:

- Locality, Overall: `src/Classes/OtlpSender.php:113` `registerShutdownHook`: destructor, hook, span registry and queue held at once across two classes
- Self-sufficiency, Overall: `src/Classes/Logger.php:202` `log`: the hidden contract of `array_filter` and three renderings of one context
- Self-sufficiency: `src/Classes/OtlpSender.php:122` `send`: which collector responses count as success is not marked
- Locality: `src/Classes/OtlpSender.php:92` `flush`: the queue is cleared before sending
- Shape: `src/Classes/OtlpSender.php:74` `http`: it only enqueues
- Navigation: `src/Classes/Span.php:32` `__construct`: the span wire format sits here while the log format has its own class

Inherited architect, would restructure first:

- Locality, Overall: `src/Classes/OtlpSender.php:113` `registerShutdownHook`: records enqueued after the drain are never sent, and nothing marks it
- Self-sufficiency: `src/Classes/OtlpSender.php:92` `flush`: the comment overstates what survives
- Shape, Overall: `src/Classes/Logger.php:9` `Logger`: 24 methods across about seven jobs
- Shape: `src/Classes/OtlpSender.php:74` `http`: the name does not say it enqueues
- Self-sufficiency: `src/Classes/Span.php:125` `endAllOpen`: writes no stderr line, although the README says one is written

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

## 2026-12-24T08:40:02Z, PR #34 at cff3368

| Seat | Navigation | Locality | Shape | Self-sufficiency | Overall |
|---|---|---|---|---|---|
| Junior A | 8.5 | 6.5 | 7.5 | 6.5 | 7 |
| Mid A | 8.5 | 6.5 | 7.5 | 6.5 | 7 |
| Maintainability senior | 8 | 6 | 7.5 | 6 | 7 |
| Inherited architect | 8 | 6 | 6.5 | 6 | 6.5 |
| Mean | 8.25 | 6.25 | 7.25 | 6.25 | 6.88 |

Junior A, hardest first:

- Locality, Self-sufficiency, Overall: `src/Classes/Span.php:93` `__destruct`: the docblock promises the span reaches the collector, which fails when nothing was queued, and two static registries must be combined to see why
- Locality, Overall: `src/Classes/OtlpSender.php:92` `flush`: the comment says re-entrant appends survive, but the `finally` drops the sender from the list `flushAll` walks
- Self-sufficiency, Overall: `src/Classes/Logger.php:202` `log`: exceptions come out three ways, and an empty or "0" message is dropped with no comment
- Self-sufficiency, Overall: `src/Classes/OtlpSender.php:122` `send`: success is one exact response body, and the encode call lacks the partial-output flag
- Shape: `src/Classes/Span.php:32` `__construct`: `context` means span attributes here and log fields in `Logger`
- Navigation, Shape: `src/Classes/OtlpSender.php:74` `http`: it only queues
- Locality: `src/Classes/Logger.php:48` `__construct`: level order reads backwards and an unknown level silently becomes debug

Mid A, hardest first:

- Locality, Self-sufficiency, Overall: `src/Classes/OtlpSender.php:113` `registerShutdownHook`: whether an unended span is delivered depends on a loop across `Span` and `OtlpSender` that neither class states
- Self-sufficiency, Overall: `src/Classes/Logger.php:202` `log`: the two outputs get different context, and the bare `array_filter` shifts text columns
- Self-sufficiency, Overall: `src/Classes/Logger.php:291` `toJson`: an exception is rendered three ways, and JSON likely loses it
- Locality, Overall: `src/Classes/OtlpSender.php:92` `flush`: the re-entrancy comment does not match the `finally`
- Self-sufficiency: `src/Classes/OtlpSender.php:122` `send`: no comment explains the success check or the missing encode flag
- Shape, Locality: `src/Classes/Span.php:32` `__construct`: public properties are copied into the payload, so later writes change nothing
- Navigation, Shape: `src/Classes/OtlpSender.php:74` `http`: the name says a request happens

Maintainability senior, hardest first:

- Locality, Self-sufficiency, Overall: `src/Classes/Span.php:93` `__destruct`: delivery of a forgotten span depends on five units in two classes, and the docblock overstates it
- Locality, Overall: `src/Classes/OtlpSender.php:92` `flush`: an item appended during a drain is no longer seen by `flushAll` or shutdown
- Self-sufficiency, Overall: `src/Classes/Logger.php:202` `log`: the payload is built before the stdout write, and nothing marks the order as significant
- Shape, Navigation: `src/Classes/Span.php:32` `__construct`: `context` means two things, and span payloads are built apart from `OtlpLogRecord`
- Self-sufficiency: `src/Classes/OtlpSender.php:122` `send`: the success check is unexplained
- Locality: `src/Classes/Logger.php:76` `copyWith`: a new logger property must be added in two places or children lose it
- Locality: `src/Classes/Span.php:108` `end`: reached from four callers at different points in the process's life

Inherited architect, would restructure first:

- Locality, Self-sufficiency, Overall: `src/Classes/Span.php:87` `__construct`: the hook that closes open spans is registered elsewhere, on first enqueue, and neither site says so
- Navigation, Shape: `src/Classes/OtlpSender.php:74` `http`: it does no HTTP
- Shape, Overall: `src/Classes/Span.php:16` `context`: span attributes under the name `Logger` uses for log context
- Self-sufficiency, Overall: `src/Classes/Logger.php:293` `toJson`: JSON loses an exception's message and trace, and nothing marks it
- Locality, Overall: `src/Classes/OtlpSender.php:92` `flush`: the `finally` breaks what the comment promises
- Shape: `src/Classes/Logger.php:202` `log`: `Logger` holds 24 methods across several concerns
