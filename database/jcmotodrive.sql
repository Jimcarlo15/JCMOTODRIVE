-- ============================================================
--  JC MOTODRIVE - E-Commerce Database Setup
--  Two Wheels. Four Wheels. One Passion.
-- ============================================================

CREATE DATABASE IF NOT EXISTS jcmotodrive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jcmotodrive;

-- ============================================================
-- TABLE: order_statuses
-- ============================================================
CREATE TABLE IF NOT EXISTS order_statuses (
    status_id   INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) NOT NULL,
    badge_color VARCHAR(20) DEFAULT 'secondary'
) ENGINE=InnoDB;

INSERT INTO order_statuses (status_name, badge_color) VALUES
('Pending',     'warning'),
('Approved',    'success'),
('Disapproved', 'danger'),
('Cancelled',   'dark'),
('Delivered',   'info');

-- ============================================================
-- TABLE: payment_modes
-- ============================================================
CREATE TABLE IF NOT EXISTS payment_modes (
    mode_id   INT AUTO_INCREMENT PRIMARY KEY,
    mode_name VARCHAR(80) NOT NULL,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

INSERT INTO payment_modes (mode_name) VALUES
('Cash on Delivery'),
('Credit Card'),
('Debit Card'),
('GCash'),
('Bank Transfer');

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    first_name    VARCHAR(80)  NOT NULL,
    last_name     VARCHAR(80)  NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20)  DEFAULT NULL,
    address       TEXT         DEFAULT NULL,
    role          ENUM('admin','customer') DEFAULT 'customer',
    profile_img   VARCHAR(255) DEFAULT NULL,
    is_active     TINYINT(1)  DEFAULT 1,
    created_at    DATETIME    DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin account (password: Admin@1234)
INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES
('JC', 'Admin', 'admin@jcmotodrive.com',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ============================================================
-- TABLE: brands
-- ============================================================
CREATE TABLE IF NOT EXISTS brands (
    brand_id    INT AUTO_INCREMENT PRIMARY KEY,
    brand_name  VARCHAR(100) NOT NULL,
    brand_slug  VARCHAR(120) NOT NULL UNIQUE,
    logo_path   VARCHAR(255) DEFAULT NULL,
    description TEXT         DEFAULT NULL,
    vehicle_type ENUM('Car','Motorcycle','Both') DEFAULT 'Both',
    is_active   TINYINT(1)  DEFAULT 1,
    created_at  DATETIME    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO brands (brand_name, brand_slug, vehicle_type, logo_path, description) VALUES
('Nissan',     'nissan',     'Car',        'https://cdn.simpleicons.org/nissan/ffffff', 'Performance & reliability redefined.'),
('Honda',      'honda',      'Both',       'https://cdn.simpleicons.org/honda/ffffff', 'Power of Dreams.'),
('Yamaha',     'yamaha',     'Motorcycle', 'assets/images/brands/yamaha.png', 'Revs your Heart.'),
('Ferrari',    'ferrari',    'Car',        'https://cdn.simpleicons.org/ferrari/ffffff', 'We are the competition.'),
('Ducati',     'ducati',     'Motorcycle', 'https://cdn.simpleicons.org/ducati/ffffff', 'L''arte della perfezione.'),
('Toyota',     'toyota',     'Car',        'https://cdn.simpleicons.org/toyota/ffffff', 'Let\'s Go Places.'),
('Kawasaki',   'kawasaki',   'Motorcycle', 'assets/images/brands/kawasaki.png', 'Let the good times roll.'),
('BMW',        'bmw',        'Both',       'https://cdn.simpleicons.org/bmw/ffffff', 'The Ultimate Driving Machine.');

-- ============================================================
-- TABLE: products
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    product_id   INT AUTO_INCREMENT PRIMARY KEY,
    brand_id     INT          NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    slug         VARCHAR(180) NOT NULL UNIQUE,
    description  TEXT         DEFAULT NULL,
    specs        TEXT         DEFAULT NULL,
    price        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    stock_qty    INT           NOT NULL DEFAULT 0,
    image_path   VARCHAR(255) DEFAULT NULL,
    vehicle_type ENUM('Car','Motorcycle','Truck','SUV','Other') DEFAULT 'Car',
    is_featured  TINYINT(1)  DEFAULT 0,
    is_active    TINYINT(1)  DEFAULT 1,
    created_at   DATETIME    DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(brand_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Get Brand IDs
SET @nissan = (SELECT brand_id FROM brands WHERE brand_name='Nissan');
SET @honda = (SELECT brand_id FROM brands WHERE brand_name='Honda');
SET @yamaha = (SELECT brand_id FROM brands WHERE brand_name='Yamaha');
SET @ferrari = (SELECT brand_id FROM brands WHERE brand_name='Ferrari');
SET @ducati = (SELECT brand_id FROM brands WHERE brand_name='Ducati');
SET @toyota = (SELECT brand_id FROM brands WHERE brand_name='Toyota');
SET @kawasaki = (SELECT brand_id FROM brands WHERE brand_name='Kawasaki');
SET @bmw = (SELECT brand_id FROM brands WHERE brand_name='BMW');

-- Insert Products
INSERT INTO products (brand_id, product_name, slug, description, specs, price, stock_qty, image_path, vehicle_type, is_featured) VALUES
(@nissan, 'Nissan GT-R Nismo', 'nissan-gtr-nismo', 
 'The ultimate street legal track car. Precision engineering meets raw power.', 
 'Engine: 3.8L Twin-Turbo V6\nHorsepower: 600 hp\n0-60 mph: 2.5s\nDrivetrain: AWD', 
 12500000.00, 2, 'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?q=80&w=800&auto=format&fit=crop', 'Car', 1),

(@honda, 'Honda Civic Type R', 'honda-civic-type-r', 
 'A high-performance hatchback that delivers thrilling driving dynamics.', 
 'Engine: 2.0L Turbocharged Inline-4\nHorsepower: 315 hp\n0-60 mph: 5.0s\nDrivetrain: FWD', 
 3800000.00, 5, 'https://images.unsplash.com/photo-1606152421802-db97b9c7a11b?q=80&w=800&auto=format&fit=crop', 'Car', 0),

(@yamaha, 'Yamaha YZF-R1M', 'yamaha-yzf-r1m', 
 'The closest thing to a street-legal MotoGP bike. Equipped with carbon fiber bodywork and electronic racing suspension.', 
 'Engine: 998cc inline 4-cylinder\nHorsepower: 200 hp\nWeight: 202 kg\nElectronics: 6-axis IMU', 
 1850000.00, 3, 'https://images.unsplash.com/photo-1580310614729-ccd69652491d?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 1),

(@ferrari, 'Ferrari F8 Tributo', 'ferrari-f8-tributo', 
 'A celebration of excellence and a tribute to the most powerful V8 in Ferrari history.', 
 'Engine: 3.9L Twin-Turbo V8\nHorsepower: 710 hp\n0-100 km/h: 2.9s\nTop Speed: 340 km/h', 
 24000000.00, 1, 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=800&auto=format&fit=crop', 'Car', 1),

(@ducati, 'Ducati Panigale V4 S', 'ducati-panigale-v4-s', 
 'A symphony of Italian emotion and track-focused performance. Born from racing.', 
 'Engine: 1,103cc Desmosedici Stradale V4\nHorsepower: 215 hp\nWeight: 195.5 kg\nSuspension: Öhlins Smart EC 2.0', 
 2100000.00, 2, 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 1),

(@toyota, 'Toyota GR Supra 3.0', 'toyota-gr-supra-3-0', 
 'The iconic sports car returns with a turbocharged inline-six and rear-wheel drive.', 
 'Engine: 3.0L Turbocharged Inline-6\nHorsepower: 382 hp\n0-60 mph: 3.9s\nDrivetrain: RWD', 
 4100000.00, 4, 'https://images.unsplash.com/photo-1603386329225-868f9b1ee6c9?q=80&w=800&auto=format&fit=crop', 'Car', 0),

(@kawasaki, 'Kawasaki Ninja H2', 'kawasaki-ninja-h2', 
 'The only supercharged production motorcycle in the world. Unmatched acceleration.', 
 'Engine: 998cc Supercharged Inline-4\nHorsepower: 228 hp\nWeight: 238 kg\nFrame: Trellis', 
 2300000.00, 1, 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 1),

(@bmw, 'BMW M 1000 RR', 'bmw-m-1000-rr', 
 'Pure racing technology for the highest performance demands in motorsport and on the road.', 
 'Engine: 999cc inline 4-cylinder\nHorsepower: 212 hp\nWeight: 192 kg\nAerodynamics: M Winglets', 
 2600000.00, 2, 'https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 0),

(@yamaha, 'Yamaha Aerox 155', 'yamaha-aerox-155',
 'The Yamaha Aerox 155 is a sporty maxi-scooter built for riders who crave style and performance. Featuring aggressive styling, advanced electronics, and the proven VVA-equipped 155cc engine, it delivers an exhilarating riding experience.',
 'Engine: 155cc Liquid-Cooled SOHC 4-Valve\nPower: 15.0 PS @ 8,000 rpm\nTorque: 13.9 Nm @ 6,500 rpm\nTransmission: CVT Automatic\nTechnology: VVA, Y-Connect Bluetooth',
 125000.00, 8, 'assets/images/products/yamaha-aerox-155.png', 'Motorcycle', 1),

(@yamaha, 'Yamaha NMAX 155', 'yamaha-nmax-155',
 'The Yamaha NMAX 155 is a premium maxi-scooter that blends elegant design with cutting-edge technology. With its powerful 155cc Blue Core engine, traction control, and connected features, the NMAX offers a refined and confident ride.',
 'Engine: 155cc Liquid-Cooled SOHC 4-Valve\nPower: 15.1 PS @ 8,000 rpm\nTorque: 13.9 Nm @ 6,500 rpm\nTransmission: CVT Automatic\nTechnology: VVA, Traction Control, Y-Connect',
 149000.00, 6, 'assets/images/products/yamaha-nmax-155.png', 'Motorcycle', 1),

(@honda, 'Honda ADV 160', 'honda-adv-160',
 'The Honda ADV 160 is a City Adventure scooter designed to tackle both urban streets and light off-road trails. With its rugged styling, adjustable windscreen, long-travel suspension, and the powerful eSP+ 160cc engine.',
 'Engine: 156.9cc Liquid-Cooled eSP+ 4-Valve\nPower: 16.0 PS @ 8,500 rpm\nTorque: 14.7 Nm @ 6,500 rpm\nTransmission: CVT Automatic\nTechnology: HSTC, Smart Key',
 165000.00, 5, 'assets/images/products/honda-adv-160.png', 'Motorcycle', 1),

(@kawasaki, 'Kawasaki Ninja ZX-10R', 'kawasaki-ninja-zx-10r',
 'The Kawasaki Ninja ZX-10R is a track-bred superbike engineered for race-winning performance. Equipped with advanced electronics derived from WorldSBK racing, this machine offers blistering acceleration.',
 'Engine: 998cc Inline 4-Cylinder DOHC\nPower: 203 PS @ 13,200 rpm\nTorque: 114.9 Nm @ 11,400 rpm\nElectronics: KCMF, KTRC, KLCM, KQS\nBrakes: Brembo Calipers, Dual 330mm',
 1150000.00, 3, 'https://images.unsplash.com/photo-1609630875171-b1321377ee65?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 1),

(@honda, 'Honda Click 160', 'honda-click-160',
 'The Honda Click 160 is a premium automatic scooter designed for the modern urban commuter. With its powerful eSP+ engine, sleek aerodynamic body, and smart features.',
 'Engine: 156.9cc Liquid-Cooled eSP+ 4-Valve\nPower: 15.8 PS @ 8,500 rpm\nTorque: 14.7 Nm @ 6,500 rpm\nTransmission: CVT Automatic\nTechnology: HSTC, Smart Key, USB-C',
 115000.00, 10, 'https://upload.wikimedia.org/wikipedia/commons/9/9b/2022_Honda_Vario_160_ABS_%2820221229%29.jpg', 'Motorcycle', 0),

(@yamaha, 'Yamaha MT-15 V2', 'yamaha-mt-15-v2',
 'The Yamaha MT-15 V2 is a naked streetfighter that delivers thrilling performance in a compact, agile package. Inspired by the legendary MT series "Dark Side of Japan" design philosophy.',
 'Engine: 155cc Liquid-Cooled SOHC VVA\nPower: 18.4 PS @ 10,000 rpm\nTorque: 13.9 Nm @ 8,000 rpm\nTransmission: 6-Speed Manual\nTechnology: VVA, Assist & Slipper Clutch',
 164000.00, 7, 'https://images.unsplash.com/photo-1558981806-ec527fa84c39?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 1),

(@kawasaki, 'Kawasaki Z900', 'kawasaki-z900',
 'The Kawasaki Z900 is a supernaked motorcycle that combines raw power with refined technology. Its distinctive "Sugomi" design language creates an aggressive, predatory stance.',
 'Engine: 948cc Inline 4-Cylinder DOHC\nPower: 125 PS @ 9,500 rpm\nTorque: 98.6 Nm @ 7,700 rpm\nElectronics: KTRC, Riding Modes\nBrakes: Dual 300mm Petal Discs',
 520000.00, 4, 'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 0),

(@ducati, 'Ducati Monster 937', 'ducati-monster-937',
 'The Ducati Monster is the icon that created the naked bike segment. Completely redesigned with a lightweight aluminum front frame, the new Monster delivers an intoxicating blend of Italian passion.',
 'Engine: 937cc L-Twin Testastretta 11°\nPower: 111 hp @ 9,250 rpm\nTorque: 93 Nm @ 6,500 rpm\nElectronics: Cornering ABS, DTC, DWC\nBrakes: Brembo M4.32 Monobloc',
 750000.00, 3, 'https://upload.wikimedia.org/wikipedia/commons/6/6c/Monster%2B_937_a.jpg', 'Motorcycle', 1),

(@bmw, 'BMW S 1000 RR', 'bmw-s-1000-rr',
 'The BMW S 1000 RR is a thoroughbred superbike that sets new benchmarks in performance and technology. With its ShiftCam variable valve timing, advanced electronics suite, and featherweight chassis.',
 'Engine: 999cc Inline 4-Cylinder ShiftCam\nPower: 210 hp @ 13,750 rpm\nTorque: 113 Nm @ 11,000 rpm\nElectronics: DTC, ABS Pro, DDC, Pit Lane Limiter',
 1450000.00, 2, 'https://images.unsplash.com/photo-1591637333184-19aa84b3e01f?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 1),

(@honda, 'Honda CBR650R', 'honda-cbr650r',
 'The Honda CBR650R is a middleweight sport bike that perfectly balances performance and practicality. Its smooth inline-four engine, aggressive supersport styling, and comfortable riding position.',
 'Engine: 648.72cc Inline 4-Cylinder DOHC\nPower: 94.5 hp @ 12,000 rpm\nTorque: 63 Nm @ 8,500 rpm\nTransmission: 6-Speed Manual',
 498000.00, 5, 'https://images.unsplash.com/photo-1558980394-4c7c9299fe96?q=80&w=800&auto=format&fit=crop', 'Motorcycle', 0),

(@toyota, 'Toyota Fortuner 2.8 GR-S', 'toyota-fortuner-grs',
 'The Toyota Fortuner GR-S is a premium midsize SUV that combines rugged off-road capability with refined luxury. Enhanced by Gazoo Racing design elements.',
 'Engine: 2.8L Turbo Diesel 4-Cylinder\nPower: 201 hp @ 3,000-3,400 rpm\nTorque: 500 Nm @ 1,600-2,800 rpm\nTransmission: 6-Speed AT\nDrivetrain: 4WD with Diff Lock',
 2350000.00, 3, 'https://upload.wikimedia.org/wikipedia/commons/2/2c/Toyota_Fortuner_LTD_4x2_20221019.jpg', 'SUV', 0),

(@nissan, 'Nissan 370Z Nismo', 'nissan-370z-nismo',
 'The Nissan 370Z Nismo is a pure, driver-focused sports car that delivers an analog driving experience in a digital world. With its naturally aspirated V6 and rear-wheel drive.',
 'Engine: 3.7L V6 DOHC\nPower: 350 hp @ 7,400 rpm\nTorque: 374 Nm @ 5,200 rpm\nTransmission: 6-Speed Manual',
 4200000.00, 2, 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=800&auto=format&fit=crop', 'Car', 0),

(@ferrari, 'Ferrari 488 GTB', 'ferrari-488-gtb',
 'The Ferrari 488 GTB is a mid-engine masterpiece that represents the pinnacle of Ferrari turbo V8 engineering. With breathtaking acceleration and razor-sharp handling.',
 'Engine: 3.9L Twin-Turbo V8\nPower: 670 hp @ 8,000 rpm\nTorque: 760 Nm @ 3,000 rpm\n0-100 km/h: 3.0s\nTop Speed: 330 km/h',
 18500000.00, 1, 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?q=80&w=800&auto=format&fit=crop', 'Car', 1);

-- ============================================================
-- TABLE: carts
-- ============================================================
CREATE TABLE IF NOT EXISTS carts (
    cart_id    INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT      NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: cart_items
-- ============================================================
CREATE TABLE IF NOT EXISTS cart_items (
    cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id      INT NOT NULL,
    product_id   INT NOT NULL,
    quantity     INT NOT NULL DEFAULT 1,
    added_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id)    REFERENCES carts(cart_id)       ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY uq_cart_product (cart_id, product_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: orders
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    order_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT            NOT NULL,
    status_id      INT            NOT NULL DEFAULT 1,
    mode_id        INT            NOT NULL,
    total_amount   DECIMAL(14,2)  NOT NULL DEFAULT 0.00,
    shipping_addr  TEXT           DEFAULT NULL,
    notes          TEXT           DEFAULT NULL,
    ordered_at     DATETIME       DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(user_id)            ON DELETE CASCADE,
    FOREIGN KEY (status_id) REFERENCES order_statuses(status_id) ON DELETE RESTRICT,
    FOREIGN KEY (mode_id)   REFERENCES payment_modes(mode_id)    ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: order_items
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT           NOT NULL,
    product_id    INT           NOT NULL,
    quantity      INT           NOT NULL DEFAULT 1,
    unit_price    DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(order_id)     ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: admin_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_logs (
    log_id     INT AUTO_INCREMENT PRIMARY KEY,
    admin_id   INT          NOT NULL,
    action     VARCHAR(255) NOT NULL,
    target     VARCHAR(100) DEFAULT NULL,
    target_id  INT          DEFAULT NULL,
    logged_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: product_reviews
-- ============================================================
CREATE TABLE IF NOT EXISTS product_reviews (
    review_id  INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT  NOT NULL,
    user_id    INT  NOT NULL,
    rating     TINYINT(1) DEFAULT 5,
    review     TEXT        DEFAULT NULL,
    created_at DATETIME    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: banners
-- ============================================================
CREATE TABLE IF NOT EXISTS banners (
    banner_id   INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) DEFAULT NULL,
    subtitle    VARCHAR(255) DEFAULT NULL,
    image_path  VARCHAR(255) NOT NULL,
    link_url    VARCHAR(255) DEFAULT NULL,
    sort_order  INT          DEFAULT 0,
    is_active   TINYINT(1)  DEFAULT 1
) ENGINE=InnoDB;
