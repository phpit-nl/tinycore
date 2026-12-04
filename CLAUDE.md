# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this repository is

A custom PHP CMS / web-application framework ("TinyCore" / SalesCore / TinyCMS). There is **no build step, package manager, test runner, or linter** — it is plain PHP served by a web server (the working directory is a WAMP webroot, `C:\wamp\www\github\tinycore`). To run it you point a vhost at a deployment whose front controller defines `ROOT_PATH` and includes the core. Changes are validated by loading pages in a browser, not by a test suite. (`application/1.0.1/views/tests/` and `core/5.0.1/views/.../tests` hold ad-hoc test *views*, not an automated suite.)

## Layered, versioned override architecture

The codebase is split into three cascading layers, each a separate top-level tree:

- `core/<version>/` — framework: utility classes, base model, generic views/templates. Two versions coexist: **`core/5.0.1/` is the active line** (almost all recent commits); `core/4.0.1/` is the previous generation (note its `*builder.cls.php` / `recordform`/`recordlist` files vs. 5.0.1's `resource*`/`oresource` files — a rename of the model layer).
- `application/<version>/` — the product built on core (currently `application/1.0.1/`): concrete models (`o*.php`), admin/editor/cronjob views, templates, snippets, language packs.
- `local/` and per-client trees like `tinycms.nl/local/` — deployment/client-specific overrides (usually just templates/CSS).

`settings/paths.php` wires these into constants `CORE_PATH`, `APPLICATION_PATH`, `LOCAL_PATH`, `ROOT_PATH` and an `include_path` ordered **local → application → core**.

### Cascading file resolution (the central mechanism)

`clsFile::getAbsolutePath('/views/foo.php')` resolves a relative path by checking **LOCAL_PATH → APPLICATION_PATH → CORE_PATH → ROOT_PATH** and returning the first that exists (see `core/5.0.1/php/file.cls.php:133`). This is how a client or the application overrides a core view, template, snippet, or asset without editing core. When adding or overriding views/templates/snippets, place the file in the correct layer rather than modifying a lower layer.

### Bootstrap / load order

1. `settings/index.php` loads core settings, then application, then local settings (`core/5.0.1/settings/index.php`).
2. `php/index.php` loads `php/oresource.php` first, then **alphabetically** auto-loads every other file in `php/`, then the application's `php/index.php`, then local's (`core/5.0.1/php/index.php`). There is no class autoloader — everything is `require_once`'d up front.
3. **Files prefixed with `.`, `-`, or `_` are skipped** by the loader. This is the convention for disabling a file: e.g. `--pdf.cls.php`, `__language.cls.php`, `__oitem.php` are intentionally not loaded. Don't "fix" these prefixes.

### Request routing

The front controller dispatches on `SELF_PATH` (the request path). `application/1.0.1/views/default.php` splits the path and maps segment 2 to `/views/<name>.php`, falling back to `/views/<name-prefix>/index.php`, resolved through the cascading lookup. A view returning an array is emitted as JSON; otherwise its output is HTML. API/REST entry points live under `core/5.0.1/views/api/` and `views/rest/`.

## Naming conventions (strict — follow them)

- `*.cls.php` → a single class named `cls<Name>` (e.g. `string.cls.php` → `clsString`). These are mostly **static utility classes** (`clsString::`, `clsDatabase::`, `clsFile::`, `clsJson::`, `clsTemplate::`).
- `*.lib.php` → procedural function/global libraries (`common.lib.php`, `xml.lib.php`, `functions.lib.php`).
- `o*.php` → **model / ORM classes** named `o<Name>` (e.g. `opage.php` → `oPage`). Models extend the base hierarchy `oResource` → `oRecord` → concrete model. They carry `$sInstanceTable` (e.g. `'#_pages'`, where `#_` is the table prefix), JSON `record_settings`, and translation tables. Use the provided accessors (`->v()`, `->a()`, etc.) and `clsDatabase` static helpers (`selectById`, `getRecord`, `getKeyRecords`, `escapeSql`, `escapeName`) for DB access — SQL is hand-built throughout.

### Coding style observed across the codebase

Hungarian-ish prefixes are pervasive and expected: `$s` string, `$a` array, `$i` int, `$o` object, `$b` bool, `$x` mixed. Indentation is **tabs**, opening braces on their own line (Allman). Match the surrounding file.

## Languages / i18n

Multilingual is first-class: language packs live in `<layer>/languages/<locale>/` (e.g. `en-us`, `nl-nl`, `de-de`, `fr-fr`, `es-es`, `it-it`, `he-il`) as PHP files, and models store per-language translations in `record_translations` JSON or a separate translation table.

## Working effectively here

- Default to editing **`core/5.0.1/`** and **`application/1.0.1/`**; treat `core/4.0.1/` as legacy unless explicitly asked.
- To disable code, prefix the filename with `-` / `_` (the established pattern); to enable, remove the prefix.
- DB credentials and `ROOT_PATH`/`ROOT_URL` come from the deployment's front controller and config (not in this repo), via `clsDB_MYSQL::connect()` in `core/5.0.1/php/db.mysql.cls.php`. The `data/`, `temp/`, and `uploads/` directories are runtime/deployment paths, not in the repo.
