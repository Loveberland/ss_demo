# Minimal frontend redesign — Robinson wayfinding lab

## Intent

Restyle the visitor and staff pages so the app reads as a clean, real indoor
wayfinding site. Presentation only. Every planted weakness in `VULN_GUIDE.md`
must behave exactly as before, and the live site must still give no hint that it
is a practice target.

## Goals
- A quiet, minimal black-on-white interface with one wayfinding accent.
- Usable on a phone (NFR-04): forms collapse to one column, map labels stay
  legible, nothing overflows.
- Same look across visitor and admin pages.

## Non-goals / anti-goals
- No change to SQL, PHP logic, query shape, form field names, methods, hidden
  inputs, or `enctype`.
- No new validation that could block an exploit path (no added `required`,
  `maxlength`, `type=url`, `accept`, CSRF tokens, confirms, CSP, role-gated nav).
- No fix to any weakness. No lab hints in the UI.

## Constraints to preserve (exploit surface)
- `search.php` query returns exactly 8 columns; the `description` cell stays
  visible (§2 hashes surface there).
- Left unescaped, exactly as now: `$q` in "Results for" (§11), review author and
  body on `store.php` (§12), the home banner (§4), the settings live preview (§4).
- Readable on the page: the `.dberr` SQL-error block (emitted by `db.php`, §2/§15),
  the QR "Generation log" (§3), the website-preview body (§13).
- `map.php` keeps the `include '/var/www/includes/' . $view` line verbatim and its
  output visible (§10).
- `page_header()` keeps calling `current_user()` on every page (§14 trigger).
- Keep GET delete links, the "Preview site" link, `phpinfo.php`, `config.php.bak`.
- Keep the `.dberr` and `--line` CSS tokens (referenced outside the edited files).

## Design system

**Color.** Paper white, near-black ink, grey hairlines, one red marker. Red means
*place on the map* only — your position and your route. Zone colours come from the
database and appear as small swatches beside a zone name, never as the theme.

- `--paper #ffffff` · `--ink #16181d` · `--muted #73787f` · `--line #e8e9eb`
- `--mark #e5372a` (you-are-here / route)

**Type.** One neo-grotesque system stack with a Thai fallback, no web font / CDN
(offline-safe). The only display move is a large, heavy floor letter.

**Layout.** Left-aligned, max width ~1040px. Thin header (wordmark + plain nav,
active link underlined). The signature element is the floor selector: two big
square letter tiles, `G` and `1`, that also switch floors — a mall lift sign.

Directory sketch:

```
G  1     Ground Floor
         [ Search shops            ]
▍Central Atrium
  SCB Bank          Bank            10:00–19:00
  Starbucks         Food & Beverage 07:00–22:00
▍Food Park
  KFC               Food & Beverage 10:00–22:00
```

- Directory and search results are hairline-separated rows, not cards. Status
  shows only when a shop is not open.
- Map: corridors grey, position and route red; min SVG width with horizontal
  scroll on phones; corridor labels (G-C3) muted, named places darker.
- Admin: same shell, clean hairline tables, form grids that collapse to one
  column on phones.
- Spend the boldness on the floor letter; keep everything else quiet. No entrance
  animations; honour reduced motion; visible keyboard focus.

## Approach

Rewrite `assets/style.css` in full and edit page markup (visitor pages, admin
pages, `layout.php`, `floors/*.php`). CSS-only is rejected because inline grid
styles in the pages override the stylesheet and break mobile. A framework rebuild
is rejected because it would disturb the lab. Move inline `grid-template-columns`
(navigate, accounts, nodes, qrcodes, stores) and the inline flex rows (search, qr)
into responsive classes.

## Task order
1. `style.css` full rewrite + `layout.php` shell (header/footer) + `index.php`
   directory. — checkpoint: user refreshes the directory.
2. `search.php`, `store.php`, `qr.php`, `navigate.php`, `map.php`, `floors/*.php`,
   `login.php`, `preview.php`.
3. Admin: `index`, `stores`, `nodes`, `qrcodes`, `qrtools`, `settings`, `accounts`.
4. Verify: re-run the guide's payloads (compare before/after), restore
   `qr_preview.png`, delete any files the upload/deser tests create, leave
   `mall123` intact. User does the browser pass (desktop + phone width).

## Verification note
This session cannot reach `localhost:8080`, so in-browser checks are done by the
user. Edits are live via the compose bind mounts.
