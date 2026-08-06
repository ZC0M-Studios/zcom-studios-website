---
title: Decode and Verify JWTs in JavaScript with WebCrypto
date: 2026-08-04
tags: [tutorials, javascript, jwt, security]
excerpt: JWTs are just base64url-encoded JSON — until you need to trust one. How to decode a token by hand and verify an HMAC signature entirely in the browser, no libraries.
---

A JSON Web Token looks opaque, but there's no magic in it: three
base64url-encoded segments joined by dots. The first two are plain JSON
anyone can read. Only the third — the signature — involves cryptography,
and the browser's built-in WebCrypto API can check it without a single
dependency.

## Anatomy in one line

```
eyJhbGciOiJIUzI1NiJ9 . eyJzdWIiOiIxMjM0In0 . SflKxwRJSMeKKF2QT4fwpM...
       header              payload                 signature
```

- **Header** — JSON describing the algorithm, e.g. `{"alg":"HS256","typ":"JWT"}`
- **Payload** — JSON claims: who the token is about, when it expires, custom data
- **Signature** — a MAC (or asymmetric signature) over `header + "." + payload`

The crucial mental model: **decoding is not verification**. Anyone can read
or forge the first two parts. The signature is the only reason to believe them.

## Step 1 — base64url decoding

JWTs use base64**url** (RFC 4648): `-` and `_` instead of `+` and `/`, and
no padding. `atob()` wants classic base64, so translate first:

```js
function b64urlToBytes(s) {
  s = s.replace(/-/g, "+").replace(/_/g, "/");
  while (s.length % 4) s += "=";
  const bin = atob(s);
  const bytes = new Uint8Array(bin.length);
  for (let i = 0; i < bin.length; i++) bytes[i] = bin.charCodeAt(i);
  return bytes;
}

function b64urlToJson(s) {
  return JSON.parse(new TextDecoder("utf-8").decode(b64urlToBytes(s)));
}
```

Going through `Uint8Array` + `TextDecoder` (rather than `atob` alone)
matters: payloads are UTF-8, and names or emoji in claims will corrupt if
you treat the bytes as Latin-1.

## Step 2 — decode

```js
function decodeJwt(token) {
  const [h, p] = token.split(".");
  return { header: b64urlToJson(h), payload: b64urlToJson(p) };
}

const { header, payload } = decodeJwt(token);
console.log(header.alg);      // "HS256"
console.log(payload.exp);     // 1722700800  ← seconds, not milliseconds!
```

That comment is the most common JWT bug in the wild: `exp`, `iat` and `nbf`
are Unix timestamps in **seconds**, while `Date.now()` returns
**milliseconds**. Compare them naively and every token looks expired — or
worse, never expired:

```js
const expired = payload.exp * 1000 < Date.now();   // multiply, then compare
```

(More on that whole class of bug in
[Unix Timestamps: Seconds, Milliseconds, and the Bug That Bites Everyone](item.php?type=tutorials&slug=unix-timestamps-guide).)

## Step 3 — verify an HMAC signature

For `HS256`/`HS384`/`HS512`, the signature is an HMAC of the first two
segments using a shared secret. WebCrypto computes it in three calls:

```js
async function verifyHs(token, secret) {
  const [h, p, sig] = token.split(".");
  const { alg } = b64urlToJson(h);
  const bits = alg.match(/^HS(256|384|512)$/);
  if (!bits) throw new Error("Not an HMAC-signed token: " + alg);

  const key = await crypto.subtle.importKey(
    "raw",
    new TextEncoder().encode(secret),
    { name: "HMAC", hash: "SHA-" + bits[1] },
    false,
    ["sign"]
  );
  const mac = await crypto.subtle.sign(
    "HMAC", key, new TextEncoder().encode(h + "." + p)
  );

  // bytes -> base64url, to compare against the token's third segment
  const computed = btoa(String.fromCharCode(...new Uint8Array(mac)))
    .replace(/\+/g, "-").replace(/\//g, "_").replace(/=+$/, "");

  return computed === sig;
}
```

If the function returns `true`, the token was produced by someone holding
that secret and hasn't been altered since. `RS*`/`ES*`/`PS*` tokens verify
with a **public key** instead — same WebCrypto API (`importKey` with the
key's JWK, then `crypto.subtle.verify`), different key plumbing.

## The security fine print

- **Never trust `alg` blindly on a server.** The classic attack sets `alg` to `none` or swaps RS256 for HS256 so the public key gets used as an HMAC secret. Servers must allowlist the algorithm they expect. In a debugging tool it's fine to follow the header; in production verification it is not.
- **Client-side verification is for debugging and transparency**, not access control — anything running in the user's browser can be bypassed by the user. Authorization decisions belong on the server.
- **Don't paste production secrets into websites.** Any website. The code above is exactly what our [JWT Decoder](item.php?type=utilities&slug=jwt-decoder) runs — locally, with no network requests, which you can confirm in the DevTools network tab — but the healthy habit is to treat any pasted secret as burned and rotate it.

## Try it

The free [JWT Decoder](item.php?type=utilities&slug=jwt-decoder) implements
this entire article — colored segment view, humanized `iat`/`nbf`/`exp`
with an expiry badge, and HS256/384/512 verification — 100% client-side.
Load its sample token, then come back and build your own from the snippets
above; the whole thing fits in about 40 lines.
