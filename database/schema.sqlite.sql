-- Mega Plus Tours and Travels — SQLite schema
-- Used for local development and small deployments. The MySQL file mirrors it.

DROP TABLE IF EXISTS activity_log;
DROP TABLE IF EXISTS page_views;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS subscribers;
DROP TABLE IF EXISTS banners;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS experiences;
DROP TABLE IF EXISTS packages;
DROP TABLE IF EXISTS destinations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    name           TEXT    NOT NULL,
    email          TEXT    NOT NULL UNIQUE,
    password_hash  TEXT    NOT NULL,
    role           TEXT    NOT NULL DEFAULT 'consultant',
    phone          TEXT    DEFAULT '',
    avatar         TEXT    DEFAULT '',
    status         TEXT    NOT NULL DEFAULT 'active',
    last_login_at  TEXT,
    created_at     TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at     TEXT
);
CREATE INDEX idx_users_role ON users(role);

CREATE TABLE destinations (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    slug             TEXT    NOT NULL UNIQUE,
    name             TEXT    NOT NULL,
    country          TEXT    NOT NULL DEFAULT '',
    city             TEXT    DEFAULT '',
    region           TEXT    NOT NULL DEFAULT 'international',
    summary          TEXT    DEFAULT '',
    description      TEXT    DEFAULT '',
    image            TEXT    DEFAULT '',
    gallery          TEXT    DEFAULT '[]',
    price_from       REAL    DEFAULT 0,
    duration_days    INTEGER DEFAULT 0,
    best_time        TEXT    DEFAULT '',
    highlights       TEXT    DEFAULT '[]',
    tags             TEXT    DEFAULT '[]',
    featured         INTEGER NOT NULL DEFAULT 0,
    status           TEXT    NOT NULL DEFAULT 'published',
    sort_order       INTEGER NOT NULL DEFAULT 0,
    meta_title       TEXT    DEFAULT '',
    meta_description TEXT    DEFAULT '',
    views            INTEGER NOT NULL DEFAULT 0,
    created_at       TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at       TEXT
);
CREATE INDEX idx_dest_status ON destinations(status);
CREATE INDEX idx_dest_region ON destinations(region);
CREATE INDEX idx_dest_featured ON destinations(featured);

CREATE TABLE packages (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    slug             TEXT    NOT NULL UNIQUE,
    title            TEXT    NOT NULL,
    subtitle         TEXT    DEFAULT '',
    destination_id   INTEGER REFERENCES destinations(id) ON DELETE SET NULL,
    location_label   TEXT    DEFAULT '',
    category         TEXT    NOT NULL DEFAULT 'international',
    summary          TEXT    DEFAULT '',
    description      TEXT    DEFAULT '',
    image            TEXT    DEFAULT '',
    gallery          TEXT    DEFAULT '[]',
    price            REAL    NOT NULL DEFAULT 0,
    old_price        REAL    DEFAULT 0,
    discount_percent REAL    DEFAULT 0,
    valid_until      TEXT    DEFAULT '',
    duration_days    INTEGER NOT NULL DEFAULT 1,
    duration_nights  INTEGER NOT NULL DEFAULT 0,
    group_size       TEXT    DEFAULT '',
    difficulty       TEXT    DEFAULT 'easy',
    best_season      TEXT    DEFAULT '',
    departure_city   TEXT    DEFAULT 'Kathmandu',
    itinerary        TEXT    DEFAULT '[]',
    inclusions       TEXT    DEFAULT '[]',
    exclusions       TEXT    DEFAULT '[]',
    faqs             TEXT    DEFAULT '[]',
    highlights       TEXT    DEFAULT '[]',
    tags             TEXT    DEFAULT '[]',
    rating           REAL    DEFAULT 0,
    reviews_count    INTEGER DEFAULT 0,
    featured         INTEGER NOT NULL DEFAULT 0,
    trending         INTEGER NOT NULL DEFAULT 0,
    status           TEXT    NOT NULL DEFAULT 'published',
    sort_order       INTEGER NOT NULL DEFAULT 0,
    meta_title       TEXT    DEFAULT '',
    meta_description TEXT    DEFAULT '',
    views            INTEGER NOT NULL DEFAULT 0,
    created_at       TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at       TEXT
);
CREATE INDEX idx_pkg_status ON packages(status);
CREATE INDEX idx_pkg_category ON packages(category);
CREATE INDEX idx_pkg_destination ON packages(destination_id);
CREATE INDEX idx_pkg_price ON packages(price);
CREATE INDEX idx_pkg_featured ON packages(featured);

CREATE TABLE experiences (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    slug             TEXT    NOT NULL UNIQUE,
    title            TEXT    NOT NULL,
    subtitle         TEXT    DEFAULT '',
    summary          TEXT    DEFAULT '',
    description      TEXT    DEFAULT '',
    image            TEXT    DEFAULT '',
    icon             TEXT    DEFAULT 'compass',
    highlights       TEXT    DEFAULT '[]',
    destinations     TEXT    DEFAULT '[]',
    status           TEXT    NOT NULL DEFAULT 'published',
    sort_order       INTEGER NOT NULL DEFAULT 0,
    meta_title       TEXT    DEFAULT '',
    meta_description TEXT    DEFAULT '',
    created_at       TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at       TEXT
);

CREATE TABLE inquiries (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    reference           TEXT    NOT NULL UNIQUE,
    type                TEXT    NOT NULL DEFAULT 'contact',
    name                TEXT    NOT NULL DEFAULT '',
    email               TEXT    DEFAULT '',
    phone               TEXT    DEFAULT '',
    country             TEXT    DEFAULT '',
    subject             TEXT    DEFAULT '',
    message             TEXT    DEFAULT '',
    destination         TEXT    DEFAULT '',
    departure_city      TEXT    DEFAULT '',
    travel_date         TEXT    DEFAULT '',
    return_date         TEXT    DEFAULT '',
    travellers_adults   INTEGER DEFAULT 1,
    travellers_children INTEGER DEFAULT 0,
    budget_min          REAL,
    budget_max          REAL,
    package_id          INTEGER REFERENCES packages(id) ON DELETE SET NULL,
    destination_id      INTEGER REFERENCES destinations(id) ON DELETE SET NULL,
    payload             TEXT    DEFAULT '[]',
    status              TEXT    NOT NULL DEFAULT 'new',
    priority            TEXT    NOT NULL DEFAULT 'normal',
    assigned_to         INTEGER REFERENCES users(id) ON DELETE SET NULL,
    admin_notes         TEXT    DEFAULT '',
    admin_reply         TEXT    DEFAULT '',
    quoted_amount       REAL,
    source              TEXT    DEFAULT 'website',
    page                TEXT    DEFAULT '',
    ip                  TEXT    DEFAULT '',
    user_agent          TEXT    DEFAULT '',
    locale              TEXT    DEFAULT 'en',
    created_at          TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at          TEXT
);
CREATE INDEX idx_inq_status ON inquiries(status);
CREATE INDEX idx_inq_type ON inquiries(type);
CREATE INDEX idx_inq_created ON inquiries(created_at);
CREATE INDEX idx_inq_assigned ON inquiries(assigned_to);

CREATE TABLE testimonials (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    name           TEXT    NOT NULL,
    location       TEXT    DEFAULT '',
    country        TEXT    DEFAULT '',
    avatar         TEXT    DEFAULT '',
    rating         REAL    NOT NULL DEFAULT 5,
    title          TEXT    DEFAULT '',
    content        TEXT    NOT NULL,
    trip           TEXT    DEFAULT '',
    destination_id INTEGER REFERENCES destinations(id) ON DELETE SET NULL,
    package_id     INTEGER REFERENCES packages(id) ON DELETE SET NULL,
    travel_date    TEXT    DEFAULT '',
    status         TEXT    NOT NULL DEFAULT 'approved',
    featured       INTEGER NOT NULL DEFAULT 0,
    sort_order     INTEGER NOT NULL DEFAULT 0,
    created_at     TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at     TEXT
);
CREATE INDEX idx_tst_status ON testimonials(status);

CREATE TABLE posts (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    slug             TEXT    NOT NULL UNIQUE,
    title            TEXT    NOT NULL,
    excerpt          TEXT    DEFAULT '',
    content          TEXT    DEFAULT '',
    image            TEXT    DEFAULT '',
    category         TEXT    NOT NULL DEFAULT 'travel-tips',
    tags             TEXT    DEFAULT '[]',
    author           TEXT    DEFAULT 'Mega Plus Travel Desk',
    read_minutes     INTEGER DEFAULT 4,
    status           TEXT    NOT NULL DEFAULT 'published',
    featured         INTEGER NOT NULL DEFAULT 0,
    published_at     TEXT,
    views            INTEGER NOT NULL DEFAULT 0,
    meta_title       TEXT    DEFAULT '',
    meta_description TEXT    DEFAULT '',
    created_at       TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at       TEXT
);
CREATE INDEX idx_post_status ON posts(status);
CREATE INDEX idx_post_category ON posts(category);
CREATE INDEX idx_post_published ON posts(published_at);

CREATE TABLE banners (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    title      TEXT    NOT NULL,
    subtitle   TEXT    DEFAULT '',
    image      TEXT    DEFAULT '',
    link_url   TEXT    DEFAULT '',
    link_text  TEXT    DEFAULT '',
    placement  TEXT    NOT NULL DEFAULT 'home_strip',
    status     TEXT    NOT NULL DEFAULT 'active',
    starts_at  TEXT    DEFAULT '',
    ends_at    TEXT    DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at TEXT
);
CREATE INDEX idx_banner_placement ON banners(placement, status);

CREATE TABLE subscribers (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    email      TEXT    NOT NULL UNIQUE,
    name       TEXT    DEFAULT '',
    status     TEXT    NOT NULL DEFAULT 'subscribed',
    source     TEXT    DEFAULT 'footer',
    token      TEXT    DEFAULT '',
    ip         TEXT    DEFAULT '',
    locale     TEXT    DEFAULT 'en',
    created_at TEXT    NOT NULL DEFAULT (datetime('now','localtime')),
    updated_at TEXT
);

CREATE TABLE settings (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    key_name   TEXT    NOT NULL UNIQUE,
    value      TEXT    DEFAULT '',
    created_at TEXT,
    updated_at TEXT
);

CREATE TABLE page_views (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    path       TEXT    NOT NULL,
    referrer   TEXT    DEFAULT '',
    visitor    TEXT    DEFAULT '',
    device     TEXT    DEFAULT 'desktop',
    created_at TEXT    NOT NULL
);
CREATE INDEX idx_views_created ON page_views(created_at);
CREATE INDEX idx_views_path ON page_views(path);

CREATE TABLE activity_log (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER,
    user_name  TEXT    DEFAULT '',
    action     TEXT    NOT NULL,
    entity     TEXT    DEFAULT '',
    entity_id  INTEGER,
    detail     TEXT    DEFAULT '',
    ip         TEXT    DEFAULT '',
    created_at TEXT    NOT NULL
);
CREATE INDEX idx_log_created ON activity_log(created_at);

-- Sessions, when SESSION_DRIVER=database (a host with no shared disk).
CREATE TABLE sessions (
    id         TEXT    PRIMARY KEY,
    payload    TEXT    NOT NULL,
    expires_at INTEGER NOT NULL,
    ip         TEXT    DEFAULT '',
    created_at TEXT    NOT NULL,
    updated_at TEXT
);
CREATE INDEX idx_sessions_expires ON sessions(expires_at);

-- Uploaded files, when STORAGE_DRIVER=database (a host with no writable disk).
-- Content is base64 so the column stays plain text on both drivers; that costs
-- a third more space and saves a pile of binary-handling differences.
CREATE TABLE media (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    pathname   TEXT    NOT NULL UNIQUE,
    filename   TEXT    NOT NULL,
    folder     TEXT    DEFAULT 'media',
    mime       TEXT    NOT NULL,
    bytes      INTEGER NOT NULL DEFAULT 0,
    checksum   TEXT    DEFAULT '',
    content    TEXT    NOT NULL,
    created_at TEXT    NOT NULL,
    updated_at TEXT
);
CREATE INDEX idx_media_folder ON media(folder);
