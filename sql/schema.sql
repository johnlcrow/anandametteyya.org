-- AnandaMetteyya.org database schema
-- Load with: mysql -u USER -p anandametteyya < sql/schema.sql

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS pages (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug          VARCHAR(191) NOT NULL,
    title         VARCHAR(255) NOT NULL,
    summary       VARCHAR(500) NULL,
    body          MEDIUMTEXT   NOT NULL,
    is_published  TINYINT(1)   NOT NULL DEFAULT 0,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pages_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
