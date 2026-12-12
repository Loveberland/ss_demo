-- Seed data. IDs are explicit so the graph references stay readable;
-- sequences are bumped at the end so later inserts from the admin UI don't collide.

INSERT INTO floors (id, code, name, level, plan_image) VALUES
	(1, 'G', 'Ground Floor',  0, 'floors/g.svg'),
	(2, '1', 'Floor 1',       1, 'floors/1.svg');

INSERT INTO zones (id, floor_id, name, color) VALUES
	(1, 1, 'North Wing',     '#2f6fb0'),
	(2, 1, 'Central Atrium', '#d9a441'),
	(3, 1, 'South Wing',     '#3f9b6d'),
	(4, 1, 'Food Park',      '#c0564b'),
	(5, 2, 'Fashion Avenue', '#8257b5'),
	(6, 2, 'Tech Zone',      '#2a9d9a'),
	(7, 2, 'Lifestyle Corner','#d2743a');

INSERT INTO categories (id, name, icon) VALUES
	(1, 'Fashion',          'shirt'),
	(2, 'Food & Beverage',  'utensils'),
	(3, 'Electronics',      'cpu'),
	(4, 'Health & Beauty',  'heart'),
	(5, 'Supermarket',      'cart'),
	(6, 'Bank',             'bank'),
	(7, 'Services',         'wrench'),
	(8, 'Entertainment',    'film');

-- Ground floor nodes (1..17)
INSERT INTO nodes (id, floor_id, label, kind, x, y) VALUES
	(1,  1, 'Main Entrance',   'entrance',  120, 560),
	(2,  1, 'G-C1',            'walk',      120, 400),
	(3,  1, 'Central Atrium',  'walk',      320, 400),
	(4,  1, 'G-C3',            'walk',      520, 400),
	(5,  1, 'G-C4',            'walk',      720, 400),
	(6,  1, 'G-C5',            'walk',      880, 400),
	(7,  1, 'G-N1',            'walk',      320, 240),
	(8,  1, 'G-N2',            'walk',      520, 240),
	(9,  1, 'G-N3',            'walk',      720, 240),
	(10, 1, 'G-S1',            'walk',      320, 560),
	(11, 1, 'G-S2',            'walk',      520, 560),
	(12, 1, 'G-S3',            'walk',      720, 560),
	(13, 1, 'Food Park',       'walk',      880, 560),
	(14, 1, 'Elevator A',      'elevator',  520, 320),
	(15, 1, 'Escalator 1',     'escalator', 720, 320),
	(16, 1, 'Stairs 1',        'stairs',    320, 320),
	(17, 1, 'Information',     'walk',      120, 240);

-- Floor 1 nodes (18..34)
INSERT INTO nodes (id, floor_id, label, kind, x, y) VALUES
	(18, 2, '1-C1',            'walk',      120, 400),
	(19, 2, '1-C2',            'walk',      320, 400),
	(20, 2, '1-C3',            'walk',      520, 400),
	(21, 2, '1-C4',            'walk',      720, 400),
	(22, 2, '1-C5',            'walk',      880, 400),
	(23, 2, '1-N1',            'walk',      320, 240),
	(24, 2, '1-N2',            'walk',      520, 240),
	(25, 2, '1-N3',            'walk',      720, 240),
	(26, 2, '1-S1',            'walk',      320, 560),
	(27, 2, '1-S2',            'walk',      520, 560),
	(28, 2, '1-S3',            'walk',      720, 560),
	(29, 2, 'Elevator A',      'elevator',  520, 320),
	(30, 2, 'Escalator 1',     'escalator', 720, 320),
	(31, 2, 'Stairs 1',        'stairs',    320, 320),
	(32, 2, '1-E1',            'walk',      880, 560),
	(33, 2, '1-W1',            'walk',      120, 240),
	(34, 2, '1-N4',            'walk',      880, 240);

-- Walkable edges on Ground floor
INSERT INTO edges (a_node, b_node, weight) VALUES
	(1,2,15),(2,3,20),(3,4,20),(4,5,20),(5,6,16),
	(2,17,16),(3,7,16),(3,10,16),(3,16,8),
	(4,8,16),(4,14,8),(5,9,16),(5,15,8),
	(7,8,20),(8,9,20),(10,11,20),(11,12,20),(6,13,16),(12,13,16);

-- Walkable edges on Floor 1
INSERT INTO edges (a_node, b_node, weight) VALUES
	(18,19,20),(19,20,20),(20,21,20),(21,22,16),
	(18,33,16),(19,23,16),(19,26,16),(19,31,8),
	(20,24,16),(20,29,8),(21,25,16),(21,30,8),
	(23,24,20),(24,25,20),(25,34,16),(26,27,20),(27,28,20),(22,32,16),(22,34,16),(28,32,16);

-- Inter-floor connectors (lift / escalator / stairs)
INSERT INTO edges (a_node, b_node, weight) VALUES
	(14,29,10),(15,30,12),(16,31,14);

INSERT INTO stores (id, name, category_id, floor_id, zone_id, node_id, description, open_time, close_time, status, phone, website, logo_path) VALUES
	(1,  'Tops Supermarket', 5, 1, 1, 7,  'Fresh groceries, bakery and ready meals.',        '08:00','22:00','open',    '02-111-2201','http://tops.example.com', NULL),
	(2,  'Watsons',          4, 1, 1, 8,  'Health, beauty and pharmacy.',                     '10:00','22:00','open',    '02-111-2202','http://watsons.example.com', NULL),
	(3,  'KFC',              2, 1, 4, 13, 'Fried chicken and quick bites.',                   '10:00','22:00','open',    '02-111-2203',NULL, NULL),
	(4,  'MK Restaurant',    2, 1, 4, 12, 'Thai suki and hot pot for the family.',            '10:00','22:00','open',    '02-111-2204',NULL, NULL),
	(5,  'SCB Bank',         6, 1, 2, 17, 'Full-service branch and ATMs.',                    '10:00','19:00','open',    '02-111-2205','http://scb.example.com', NULL),
	(6,  'Starbucks',        2, 1, 2, 2,  'Coffee, tea and pastries by the atrium.',          '07:00','22:00','open',    '02-111-2206',NULL, NULL),
	(7,  'Uniqlo',           1, 2, 5, 23, 'Everyday basics and LifeWear.',                    '10:00','22:00','open',    '02-111-2207','http://uniqlo.example.com', NULL),
	(8,  'H&M',              1, 2, 5, 24, 'Fashion for the whole family.',                    '10:00','22:00','open',    '02-111-2208','http://hm.example.com', NULL),
	(9,  'Power Buy',        3, 2, 6, 25, 'TVs, appliances and gadgets.',                     '10:00','22:00','open',    '02-111-2209','http://powerbuy.example.com', NULL),
	(10, 'Banana IT',        3, 2, 6, 34, 'Phones, laptops and accessories.',                 '10:00','22:00','open',    '02-111-2210','http://bnn.example.com', NULL),
	(11, 'B2S',              7, 2, 7, 26, 'Books, stationery and gifts.',                     '10:00','22:00','open',    '02-111-2211','http://b2s.example.com', NULL),
	(12, 'Major Cineplex',   8, 2, 7, 28, 'Six screens, latest releases.',                    '10:00','00:00','open',    '02-111-2212','http://majorcineplex.example.com', NULL);

INSERT INTO facilities (floor_id, zone_id, node_id, name, kind) VALUES
	(1, 2, 16, 'Restroom (G)',          'toilet'),
	(1, 2, 17, 'ATM Corner',            'atm'),
	(1, 2, 17, 'Information Desk',       'info'),
	(1, 1, 1,  'Parking Entrance',       'parking'),
	(2, 6, 31, 'Restroom (Floor 1)',     'toilet'),
	(2, 7, 33, 'Prayer Room',            'prayer'),
	(2, 7, 28, 'First Aid',              'firstaid');

INSERT INTO qrcodes (code, node_id, label) VALUES
	('QR-G01', 1,  'Main Entrance'),
	('QR-G02', 3,  'Central Atrium'),
	('QR-G03', 13, 'Food Park'),
	('QR-G04', 7,  'North Wing (G)'),
	('QR-G05', 17, 'Information Desk'),
	('QR-101', 18, 'Floor 1 Landing'),
	('QR-102', 20, 'Fashion Avenue'),
	('QR-103', 25, 'Tech Zone'),
	('QR-104', 28, 'Cineplex Lobby'),
	('QR-105', 29, 'Elevator A (Floor 1)');

INSERT INTO reviews (store_id, author, rating, body) VALUES
	(7, 'Nok',      5, 'Great staff, found my size right away.'),
	(7, 'Arthit',   4, 'A bit crowded on weekends but good prices.'),
	(9, 'Mild',     5, 'Got a good deal on a new TV.'),
	(12,'Beer',     4, 'Comfy seats, sound could be louder.'),
	(3, 'Fah',      3, 'Standard KFC, quick service.');

INSERT INTO admins (id, username, password, full_name, role, status) VALUES
	(1, 'admin',      '0192023a7bbd73250516f069df18b500', 'Primary Admin',   'admin',      'active'),
	(2, 'editor1',    '7c6a180b36896a0a8c02787eeafb0e4c', 'Content Editor',  'editor',     'active'),
	(3, 'mall',       '3c63fe4e1023b95042573c6624933274', 'Mall Operations', 'superadmin', 'active'),
	(4, 'backup_svc', 'f065d609e55983bc6087c073c91c9bc7', 'Backup Service',  'editor',     'active'),
	(5, 'suspended1', '098f6bcd4621d373cade4e832627b4f6', 'Former Staff',    'editor',     'suspended');

INSERT INTO settings (skey, svalue) VALUES
	('mall_name',   'Robinson Lifestyle Lat Krabang'),
	('home_banner', 'Welcome to {{ mall_name }} — open daily 10:00 to 22:00.'),
	('map_tile_base','http://tiles.internal/robinson');

-- Keep sequences ahead of the explicit IDs above.
SELECT setval('floors_id_seq',     (SELECT MAX(id) FROM floors));
SELECT setval('zones_id_seq',      (SELECT MAX(id) FROM zones));
SELECT setval('categories_id_seq', (SELECT MAX(id) FROM categories));
SELECT setval('nodes_id_seq',      (SELECT MAX(id) FROM nodes));
SELECT setval('stores_id_seq',     (SELECT MAX(id) FROM stores));
SELECT setval('admins_id_seq',     (SELECT MAX(id) FROM admins));
