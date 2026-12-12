-- Schema for the Robinson Lifestyle Lat Krabang indoor-navigation demo.

CREATE TABLE floors (
	id          SERIAL PRIMARY KEY,
	code        TEXT NOT NULL,        -- "G", "1", ...
	name        TEXT NOT NULL,
	level       INT  NOT NULL,        -- numeric order, used for inter-floor hints
	plan_image  TEXT                  -- path under assets/floors, drawn as the map backdrop
);

CREATE TABLE zones (
	id        SERIAL PRIMARY KEY,
	floor_id  INT NOT NULL REFERENCES floors(id),
	name      TEXT NOT NULL,
	color     TEXT NOT NULL           -- zone tint on the directory board
);

CREATE TABLE categories (
	id    SERIAL PRIMARY KEY,
	name  TEXT NOT NULL,
	icon  TEXT
);

-- Graph of walkable points. Connector nodes (lift/stairs/escalator) link two floors.
CREATE TABLE nodes (
	id        SERIAL PRIMARY KEY,
	floor_id  INT NOT NULL REFERENCES floors(id),
	label     TEXT NOT NULL,
	kind      TEXT NOT NULL DEFAULT 'walk',  -- walk | entrance | elevator | stairs | escalator
	x         INT NOT NULL,
	y         INT NOT NULL
);

CREATE TABLE edges (
	id        SERIAL PRIMARY KEY,
	a_node    INT NOT NULL REFERENCES nodes(id),
	b_node    INT NOT NULL REFERENCES nodes(id),
	weight    INT NOT NULL DEFAULT 1   -- walking distance (metres, roughly)
);

CREATE TABLE stores (
	id           SERIAL PRIMARY KEY,
	name         TEXT NOT NULL,
	category_id  INT REFERENCES categories(id),
	floor_id     INT REFERENCES floors(id),
	zone_id      INT REFERENCES zones(id),
	node_id      INT REFERENCES nodes(id),
	description  TEXT,
	open_time    TEXT,
	close_time   TEXT,
	status       TEXT DEFAULT 'open',   -- open | closed | renovating
	phone        TEXT,
	website      TEXT,
	logo_path    TEXT
);

CREATE TABLE facilities (
	id        SERIAL PRIMARY KEY,
	floor_id  INT REFERENCES floors(id),
	zone_id   INT REFERENCES zones(id),
	node_id   INT REFERENCES nodes(id),
	name      TEXT NOT NULL,
	kind      TEXT NOT NULL            -- toilet | atm | info | parking | prayer | firstaid
);

CREATE TABLE qrcodes (
	id        SERIAL PRIMARY KEY,
	code      TEXT NOT NULL UNIQUE,    -- the token printed on the physical sticker
	node_id   INT NOT NULL REFERENCES nodes(id),
	label     TEXT
);

CREATE TABLE reviews (
	id         SERIAL PRIMARY KEY,
	store_id   INT NOT NULL REFERENCES stores(id),
	author     TEXT NOT NULL,
	rating     INT  NOT NULL DEFAULT 5,
	body       TEXT NOT NULL,
	created_at TIMESTAMP DEFAULT now()
);

CREATE TABLE admins (
	id         SERIAL PRIMARY KEY,
	username   TEXT NOT NULL UNIQUE,
	password   TEXT NOT NULL,          -- md5 hex
	full_name  TEXT,
	role       TEXT NOT NULL DEFAULT 'editor',  -- editor | admin | superadmin(mall)
	status     TEXT NOT NULL DEFAULT 'active',  -- active | suspended
	created_at TIMESTAMP DEFAULT now()
);

-- Admin-editable dynamic signage banner shown on the home screen.
CREATE TABLE settings (
	skey   TEXT PRIMARY KEY,
	svalue TEXT
);
