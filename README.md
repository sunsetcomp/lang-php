<div align="center">

<img src="banner.png" width="100%" alt="PHP — Sunset Polyglot banner" />

<br/><br/>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![CLI tool](https://img.shields.io/badge/CLI-tiny%20tool-22c55e?style=for-the-badge&logo=gnometerminal&logoColor=white)
![No dependencies](https://img.shields.io/badge/dependencies-0-0ea5e9?style=for-the-badge)
![License MIT](https://img.shields.io/badge/license-MIT-facc15?style=for-the-badge)

**The pragmatic web workhorse, clean and simple**

[🌐 Showcase website](https://sunsetcomp.github.io/showcase/) · [👤 sunsetcomp](https://github.com/sunsetcomp) · [⭐ LarpX Next](https://github.com/sunsetcomp/LarpX) · [💜 Fluxer](https://fluxer.gg/lwgea7Sl)

</div>

---

## PHP · Sunset Polyglot

A tiny zero-dependency **PHP** CLI from the **Sunset Polyglot Showcase** — 12 languages, one consistent toolkit. It greets you, prints Fibonacci numbers and finds primes, all in a few readable lines of idiomatic PHP.

### What it does

| Command | Output | Example |
| --- | --- | --- |
| `hello [name]` | Friendly greeting | `hello Sunset` |
| `fib [n]` | First `n` Fibonacci numbers (default 10, max 50) | `fib 10` |
| `primes [limit]` | Primes up to `limit` (default 30, max 200) | `primes 30` |
| `version` | CLI name and version | `version` |
| `help` | Usage summary | `help` |

### Quick start

Requires **PHP 8.1+** (CLI). No Composer packages.

```bash
php index.php hello Sunset
php index.php fib 10
php index.php primes 30
```

### Sample output

```text
$ php index.php hello Sunset
Hello, Sunset! Welcome to PHP x Sunset Polyglot.
$ php index.php fib 10
0 1 1 2 3 5 8 13 21 34
$ php index.php primes 30
2 3 5 7 11 13 17 19 23 29
$ php index.php version
lang-php v1.0.0 - sunsetcomp
```

### Project structure

```text
lang-php/
├── index.php
├── banner.png
├── LICENSE
└── README.md
```

### Code

The whole program lives in [`index.php`](./index.php) — standard library only, no generated code, no hidden dependencies.

---

<div align="center">

### Sunset Polyglot Showcase

**12 languages · one style · tiny useful tools**

[Python](https://github.com/sunsetcomp/lang-python) · [Go](https://github.com/sunsetcomp/lang-go) · [C++](https://github.com/sunsetcomp/lang-cpp) · [Rust](https://github.com/sunsetcomp/lang-rust) · [JavaScript](https://github.com/sunsetcomp/lang-javascript) · [Swift](https://github.com/sunsetcomp/lang-swift) · [Java](https://github.com/sunsetcomp/lang-java) · [Kotlin](https://github.com/sunsetcomp/lang-kotlin) · [PHP](https://github.com/sunsetcomp/lang-php) · [TypeScript](https://github.com/sunsetcomp/lang-typescript) · [Lua](https://github.com/sunsetcomp/lang-lua) · [Zig](https://github.com/sunsetcomp/lang-zig)

[Open the showcase website](https://sunsetcomp.github.io/showcase/) · [All repositories](https://github.com/sunsetcomp?tab=repositories)

<sub>Built by <a href="https://github.com/sunsetcomp">sunsetcomp</a> · MIT License · 2026</sub>

</div>
