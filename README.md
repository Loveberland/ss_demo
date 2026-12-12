# Robinson Lifestyle Lat Krabang — Indoor Wayfinding (vulnerable demo)

A small indoor mall-navigation web app built from the course requirement
(`requiremend.pdf`, `UseCaseDiagram.jpeg`). Visitors search for shops, browse
floor maps, scan a QR code to drop a "You Are Here" pin, and get walking
directions across floors. Staff sign in to manage stores, the map graph, QR
stickers, signage, and accounts.

It is also a practice target. The app is **deliberately insecure** and is meant
to be attacked in a lab you control. The answer key, with one entry per bug, is
in [`VULN_GUIDE.md`](VULN_GUIDE.md).

## Warning

Every weakness here is intentional. Do not expose this on a network anyone else
can reach, do not reuse any of its code, and do not put real data in it. Run it
on your own machine and shut it down when you are done.

## Stack

- PHP 8.2 on Apache (server-rendered, no build step)
- PostgreSQL 16
- Docker Compose, three moving parts: the web container, the database, and a
  first-boot seed that loads the schema and sample data

## Run it

```sh
docker compose up -d --build
```

Then open:

- App: http://localhost:8080
- PostgreSQL (if you want to poke it directly): `localhost:5432`, database
  `malldb`, user `mallapp`, password `mallapp_pw`

The database seeds itself on first boot: 2 floors, 12 stores, 34 map nodes with
paths, 10 QR codes, a few reviews, and 5 staff accounts.

### On Windows

The same command works. You need Docker Desktop (with the WSL 2 backend), then
from the repo folder in PowerShell or Command Prompt:

```powershell
docker compose up -d --build
```

Open http://localhost:8080. The repo ships a `.gitattributes` that forces LF line
endings, and the image strips any stray carriage returns at build time, so the
entrypoint runs whether you cloned on Windows, macOS, or Linux.

For the `VULN_GUIDE.md` examples, Windows 10 and 11 include `curl.exe`. Quoting
differs from a Unix shell: in PowerShell wrap payloads in single quotes, for
example `--data-urlencode 'username=admin'' -- '`. The browser steps in the guide
work unchanged.

### Reset to a clean state

```sh
docker compose down -v && docker compose up -d --build
```

The `-v` drops the Postgres volume, so the seed runs again from scratch.

## Default accounts

| Username     | Password      | Role       | Notes                 |
|--------------|---------------|------------|-----------------------|
| `admin`      | `admin123`    | admin      | main console          |
| `editor1`    | `password1`   | editor     | content only          |
| `mall`       | `mall123`     | superadmin | manages accounts      |
| `backup_svc` | `Summer2024!` | editor     | service account       |
| `suspended1` | `test`        | editor     | suspended (cannot log in) |

## Layout

```
docker-compose.yml        three services + the seed mount
web/
  Dockerfile              php:8.2-apache + pdo_pgsql, gd, qrencode
  php.lab.ini             lab-friendly PHP settings
  docker-entrypoint.sh    makes uploads writable, then starts Apache
  db/
    01_schema.sql         tables
    02_seed.sql           sample data
  includes/               shared code, served from outside the web root
    config.php db.php auth.php helpers.php layout.php gadgets.php
    floors/G.php floors/1.php   floor legend partials
  public/                 Apache document root
    index.php search.php store.php review.php map.php qr.php navigate.php
    preview.php login.php logout.php
    assets/style.css
    uploads/              user-uploaded store logos (writable)
    admin/                stores, nodes, qrcodes, qrtools, settings, accounts
```

## Requirement coverage

- Store search and detail (FR-01, FR-02)
- Floor maps and zones (FR-03)
- QR positioning (FR-04, FR-06)
- Route calculation with distance, across floors via lifts/stairs/escalators
  (FR-05, FR-07), using Dijkstra over the node graph
- Admin CRUD for stores, floors/zones data, map nodes and paths, and QR codes
  (FR-08 to FR-11)
- Staff sign-in and the mall-side account management (FR-12 to FR-16)

Real-time position and off-route rerouting (REQ-05, REQ-07, REQ-08) are modelled
as QR checkpoints: scan another sticker and the next route is computed from the
new node. Indoor GPS is not simulated.
