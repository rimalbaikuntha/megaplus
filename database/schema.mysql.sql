-- Mega Plus Tours and Travels — MySQL / MariaDB schema
-- Import this in phpMyAdmin (cPanel) or run:  mysql -u user -p dbname < schema.mysql.sql
-- Then run `php database/install.php --seed-only` to load the starter content.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS media;
DROP TABLE IF EXISTS sessions;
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

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(120) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(32)  NOT NULL DEFAULT 'consultant',
    phone         VARCHAR(40)  DEFAULT '',
    avatar        VARCHAR(255) DEFAULT '',
    status        VARCHAR(20)  NOT NULL DEFAULT 'active',
    last_login_at DATETIME     NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE destinations (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug             VARCHAR(190) NOT NULL,
    name             VARCHAR(160) NOT NULL,
    country          VARCHAR(90)  NOT NULL DEFAULT '',
    city             VARCHAR(90)  DEFAULT '',
    region           VARCHAR(40)  NOT NULL DEFAULT 'international',
    summary          VARCHAR(500) DEFAULT '',
    description      MEDIUMTEXT,
    image            VARCHAR(255) DEFAULT '',
    gallery          TEXT,
    price_from       DECIMAL(12,2) DEFAULT 0,
    duration_days    SMALLINT     DEFAULT 0,
    best_time        VARCHAR(160) DEFAULT '',
    highlights       TEXT,
    tags             TEXT,
    featured         TINYINT(1)   NOT NULL DEFAULT 0,
    status           VARCHAR(20)  NOT NULL DEFAULT 'published',
    sort_order       SMALLINT     NOT NULL DEFAULT 0,
    meta_title       VARCHAR(190) DEFAULT '',
    meta_description VARCHAR(320) DEFAULT '',
    views            INT UNSIGNED NOT NULL DEFAULT 0,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_dest_slug (slug),
    KEY idx_dest_status (status),
    KEY idx_dest_region (region),
    KEY idx_dest_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE packages (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug             VARCHAR(190) NOT NULL,
    title            VARCHAR(190) NOT NULL,
    subtitle         VARCHAR(255) DEFAULT '',
    destination_id   INT UNSIGNED NULL,
    location_label   VARCHAR(160) DEFAULT '',
    category         VARCHAR(40)  NOT NULL DEFAULT 'international',
    summary          VARCHAR(600) DEFAULT '',
    description      MEDIUMTEXT,
    image            VARCHAR(255) DEFAULT '',
    gallery          TEXT,
    price            DECIMAL(12,2) NOT NULL DEFAULT 0,
    old_price        DECIMAL(12,2) DEFAULT 0,
    discount_percent DECIMAL(5,2)  DEFAULT 0,
    valid_until      VARCHAR(20)  DEFAULT '',
    duration_days    SMALLINT     NOT NULL DEFAULT 1,
    duration_nights  SMALLINT     NOT NULL DEFAULT 0,
    group_size       VARCHAR(60)  DEFAULT '',
    difficulty       VARCHAR(20)  DEFAULT 'easy',
    best_season      VARCHAR(160) DEFAULT '',
    departure_city   VARCHAR(90)  DEFAULT 'Kathmandu',
    itinerary        MEDIUMTEXT,
    inclusions       TEXT,
    exclusions       TEXT,
    faqs             MEDIUMTEXT,
    highlights       TEXT,
    tags             TEXT,
    rating           DECIMAL(3,2) DEFAULT 0,
    reviews_count    INT          DEFAULT 0,
    featured         TINYINT(1)   NOT NULL DEFAULT 0,
    trending         TINYINT(1)   NOT NULL DEFAULT 0,
    status           VARCHAR(20)  NOT NULL DEFAULT 'published',
    sort_order       SMALLINT     NOT NULL DEFAULT 0,
    meta_title       VARCHAR(190) DEFAULT '',
    meta_description VARCHAR(320) DEFAULT '',
    views            INT UNSIGNED NOT NULL DEFAULT 0,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pkg_slug (slug),
    KEY idx_pkg_status (status),
    KEY idx_pkg_category (category),
    KEY idx_pkg_destination (destination_id),
    KEY idx_pkg_price (price),
    KEY idx_pkg_featured (featured),
    CONSTRAINT fk_pkg_dest FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiences (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug             VARCHAR(190) NOT NULL,
    title            VARCHAR(160) NOT NULL,
    subtitle         VARCHAR(255) DEFAULT '',
    summary          VARCHAR(600) DEFAULT '',
    description      MEDIUMTEXT,
    image            VARCHAR(255) DEFAULT '',
    icon             VARCHAR(40)  DEFAULT 'compass',
    highlights       TEXT,
    destinations     TEXT,
    status           VARCHAR(20)  NOT NULL DEFAULT 'published',
    sort_order       SMALLINT     NOT NULL DEFAULT 0,
    meta_title       VARCHAR(190) DEFAULT '',
    meta_description VARCHAR(320) DEFAULT '',
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_exp_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE inquiries (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reference           VARCHAR(40)  NOT NULL,
    type                VARCHAR(30)  NOT NULL DEFAULT 'contact',
    name                VARCHAR(140) NOT NULL DEFAULT '',
    email               VARCHAR(190) DEFAULT '',
    phone               VARCHAR(40)  DEFAULT '',
    country             VARCHAR(90)  DEFAULT '',
    subject             VARCHAR(190) DEFAULT '',
    message             TEXT,
    destination         VARCHAR(190) DEFAULT '',
    departure_city      VARCHAR(90)  DEFAULT '',
    travel_date         VARCHAR(20)  DEFAULT '',
    return_date         VARCHAR(20)  DEFAULT '',
    travellers_adults   SMALLINT     DEFAULT 1,
    travellers_children SMALLINT     DEFAULT 0,
    budget_min          DECIMAL(12,2) NULL,
    budget_max          DECIMAL(12,2) NULL,
    package_id          INT UNSIGNED NULL,
    destination_id      INT UNSIGNED NULL,
    payload             MEDIUMTEXT,
    status              VARCHAR(20)  NOT NULL DEFAULT 'new',
    priority            VARCHAR(20)  NOT NULL DEFAULT 'normal',
    assigned_to         INT UNSIGNED NULL,
    admin_notes         TEXT,
    admin_reply         TEXT,
    quoted_amount       DECIMAL(12,2) NULL,
    source              VARCHAR(60)  DEFAULT 'website',
    page                VARCHAR(200) DEFAULT '',
    ip                  VARCHAR(45)  DEFAULT '',
    user_agent          VARCHAR(255) DEFAULT '',
    locale              VARCHAR(5)   DEFAULT 'en',
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_inq_reference (reference),
    KEY idx_inq_status (status),
    KEY idx_inq_type (type),
    KEY idx_inq_created (created_at),
    KEY idx_inq_assigned (assigned_to),
    CONSTRAINT fk_inq_pkg  FOREIGN KEY (package_id)     REFERENCES packages(id)     ON DELETE SET NULL,
    CONSTRAINT fk_inq_dest FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
    CONSTRAINT fk_inq_user FOREIGN KEY (assigned_to)    REFERENCES users(id)        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE testimonials (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name           VARCHAR(140) NOT NULL,
    location       VARCHAR(120) DEFAULT '',
    country        VARCHAR(90)  DEFAULT '',
    avatar         VARCHAR(255) DEFAULT '',
    rating         DECIMAL(3,2) NOT NULL DEFAULT 5,
    title          VARCHAR(190) DEFAULT '',
    content        TEXT         NOT NULL,
    trip           VARCHAR(190) DEFAULT '',
    destination_id INT UNSIGNED NULL,
    package_id     INT UNSIGNED NULL,
    travel_date    VARCHAR(30)  DEFAULT '',
    status         VARCHAR(20)  NOT NULL DEFAULT 'approved',
    featured       TINYINT(1)   NOT NULL DEFAULT 0,
    sort_order     SMALLINT     NOT NULL DEFAULT 0,
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME     NULL,
    PRIMARY KEY (id),
    KEY idx_tst_status (status),
    CONSTRAINT fk_tst_dest FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE SET NULL,
    CONSTRAINT fk_tst_pkg  FOREIGN KEY (package_id)     REFERENCES packages(id)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE posts (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug             VARCHAR(190) NOT NULL,
    title            VARCHAR(190) NOT NULL,
    excerpt          VARCHAR(600) DEFAULT '',
    content          LONGTEXT,
    image            VARCHAR(255) DEFAULT '',
    category         VARCHAR(50)  NOT NULL DEFAULT 'travel-tips',
    tags             TEXT,
    author           VARCHAR(120) DEFAULT 'Mega Plus Travel Desk',
    read_minutes     SMALLINT     DEFAULT 4,
    status           VARCHAR(20)  NOT NULL DEFAULT 'published',
    featured         TINYINT(1)   NOT NULL DEFAULT 0,
    published_at     DATETIME     NULL,
    views            INT UNSIGNED NOT NULL DEFAULT 0,
    meta_title       VARCHAR(190) DEFAULT '',
    meta_description VARCHAR(320) DEFAULT '',
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_post_slug (slug),
    KEY idx_post_status (status),
    KEY idx_post_category (category),
    KEY idx_post_published (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE banners (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title      VARCHAR(190) NOT NULL,
    subtitle   VARCHAR(320) DEFAULT '',
    image      VARCHAR(255) DEFAULT '',
    link_url   VARCHAR(255) DEFAULT '',
    link_text  VARCHAR(90)  DEFAULT '',
    placement  VARCHAR(40)  NOT NULL DEFAULT 'home_strip',
    status     VARCHAR(20)  NOT NULL DEFAULT 'active',
    starts_at  VARCHAR(20)  DEFAULT '',
    ends_at    VARCHAR(20)  DEFAULT '',
    sort_order SMALLINT     NOT NULL DEFAULT 0,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     NULL,
    PRIMARY KEY (id),
    KEY idx_banner_placement (placement, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE subscribers (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email      VARCHAR(190) NOT NULL,
    name       VARCHAR(120) DEFAULT '',
    status     VARCHAR(20)  NOT NULL DEFAULT 'subscribed',
    source     VARCHAR(60)  DEFAULT 'footer',
    token      VARCHAR(64)  DEFAULT '',
    ip         VARCHAR(45)  DEFAULT '',
    locale     VARCHAR(5)   DEFAULT 'en',
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sub_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    key_name   VARCHAR(120) NOT NULL,
    value      MEDIUMTEXT,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_set_key (key_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE page_views (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    path       VARCHAR(255) NOT NULL,
    referrer   VARCHAR(255) DEFAULT '',
    visitor    VARCHAR(32)  DEFAULT '',
    device     VARCHAR(16)  DEFAULT 'desktop',
    created_at DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_views_created (created_at),
    KEY idx_views_path (path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_log (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NULL,
    user_name  VARCHAR(120) DEFAULT '',
    action     VARCHAR(60)  NOT NULL,
    entity     VARCHAR(60)  DEFAULT '',
    entity_id  INT UNSIGNED NULL,
    detail     VARCHAR(500) DEFAULT '',
    ip         VARCHAR(45)  DEFAULT '',
    created_at DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_log_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sessions, when SESSION_DRIVER=database (a host with no shared disk).
CREATE TABLE sessions (
    id         VARCHAR(128) NOT NULL,
    payload    MEDIUMTEXT   NOT NULL,
    expires_at INT UNSIGNED NOT NULL,
    ip         VARCHAR(45)  DEFAULT '',
    created_at DATETIME     NOT NULL,
    updated_at DATETIME     NULL,
    PRIMARY KEY (id),
    KEY idx_sessions_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Uploaded files, when STORAGE_DRIVER=database (a host with no writable disk).
-- Content is base64 so the column stays plain text on both drivers; that costs
-- a third more space and saves a pile of binary-handling differences.
CREATE TABLE media (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pathname   VARCHAR(255) NOT NULL,
    filename   VARCHAR(160) NOT NULL,
    folder     VARCHAR(60)  DEFAULT 'media',
    mime       VARCHAR(80)  NOT NULL,
    bytes      INT UNSIGNED NOT NULL DEFAULT 0,
    checksum   VARCHAR(64)  DEFAULT '',
    content    LONGTEXT     NOT NULL,
    created_at DATETIME     NOT NULL,
    updated_at DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_media_pathname (pathname),
    KEY idx_media_folder (folder)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
