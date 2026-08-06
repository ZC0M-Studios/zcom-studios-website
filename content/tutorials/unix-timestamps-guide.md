---
title: Unix Timestamps: Seconds, Milliseconds, and the Bug That Bites Everyone
date: 2026-08-04
tags: [tutorials, time, javascript, php]
excerpt: Epoch time is the simplest way computers store time — and the ×1000 mismatch between seconds and milliseconds is still the most common time bug in production. A working guide for JS, PHP, Python and SQL.
---

A Unix timestamp is the number of seconds elapsed since
`1970-01-01 00:00:00 UTC`. One integer, no timezone, no format ambiguity,
trivially comparable and sortable. It's how databases, logs, JWTs and APIs
store time — and the reason it causes so many bugs is not that it's
complicated, but that four different *precisions* of it are in circulation
and they all look like plausible numbers.

## The four precisions

- **Seconds** — 10 digits today (`1722700800`). Unix, PHP `time()`, MySQL, JWT `exp`/`iat`.
- **Milliseconds** — 13 digits (`1722700800000`). JavaScript `Date.now()`, Java, MongoDB.
- **Microseconds** — 16 digits. PostgreSQL internals, some Python APIs.
- **Nanoseconds** — 19 digits. Go `time.UnixNano()`, tracing systems.

Each step is a factor of 1000, so you can identify the unit by digit count
alone — which is exactly what our
[timestamp converter](item.php?type=utilities&slug=timestamp-converter)
does when you paste an unknown value into it.

## The ×1000 bug

The single most common time bug in production code is comparing seconds
against milliseconds. JavaScript is the usual crime scene, because the
language speaks milliseconds while almost everything it talks to speaks
seconds:

```js
// JWT exp claims are in SECONDS. Date.now() is MILLISECONDS.

// ✗ wrong — compares 1722700800 against 1722700800000
if (payload.exp < Date.now()) logout();      // every token looks expired

// ✓ right
if (payload.exp * 1000 < Date.now()) logout();
```

The failure modes are nasty because they're silent: a seconds value
interpreted as milliseconds lands in **January 1970**, and a milliseconds
value interpreted as seconds lands in the year **56,000-something**. If a
date in your UI shows 1970 or a far-future year, you don't have a data
problem — you have a unit problem.

## Getting the current timestamp

```js
// JavaScript
Math.floor(Date.now() / 1000)   // seconds
Date.now()                      // milliseconds
```

```php
// PHP
time();                          // seconds
(int) (microtime(true) * 1000);  // milliseconds
```

```python
# Python
import time
int(time.time())                 # seconds
time.time_ns() // 1_000_000     # milliseconds
```

```sql
-- MySQL
SELECT UNIX_TIMESTAMP();
-- PostgreSQL
SELECT EXTRACT(EPOCH FROM NOW())::bigint;
```

```bash
# shell
date +%s
```

## Converting both directions

```js
// JavaScript: timestamp -> date
const d = new Date(1722700800 * 1000);
d.toISOString();                 // "2026-08-03T16:00:00.000Z"

// date -> timestamp
Math.floor(new Date("2026-08-03T16:00:00Z").getTime() / 1000);
```

```php
// PHP: timestamp -> date
date("Y-m-d H:i:s", 1722700800);          // server timezone
gmdate("Y-m-d H:i:s", 1722700800);        // UTC

// date -> timestamp
strtotime("2026-08-03 16:00:00 UTC");
```

```python
# Python: timestamp -> datetime (always be explicit about UTC)
from datetime import datetime, timezone
datetime.fromtimestamp(1722700800, tz=timezone.utc)

# datetime -> timestamp
int(datetime(2026, 8, 3, 16, 0, tzinfo=timezone.utc).timestamp())
```

## The timezone truth

A Unix timestamp **has no timezone**. It identifies an instant; timezones
only enter when you *format* that instant for a human. This is a feature —
store timestamps (or UTC), convert at the display edge, and daylight-saving
bugs largely disappear. The corollary: if two systems disagree about what
time an event happened, one of them formatted too early. Keep the integer
as long as possible.

Two smaller traps worth knowing: timestamps before 1970 are simply
negative numbers (they're valid — handle them), and legacy systems storing
seconds in a signed 32-bit integer overflow on
**January 19, 2038** — any of them still alive today are already a
migration project.

## Skip the mental math

For day-to-day conversion — pasting an unknown timestamp out of a log,
grabbing "now" in the right precision, turning a date into an epoch value —
our free [Unix Timestamp Converter](item.php?type=utilities&slug=timestamp-converter)
does all of the above with auto-detection and click-to-copy, entirely in
your browser. If you work with JWTs specifically, the
[WebCrypto JWT tutorial](item.php?type=tutorials&slug=verify-jwt-webcrypto)
shows the seconds-vs-milliseconds rule in its natural habitat.
