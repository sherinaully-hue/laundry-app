-- Skema MySQL Laundry (Laravel 10).
-- Gunakan migrasi Laravel sebagai sumber skema utama: php artisan migrate
CREATE DATABASE IF NOT EXISTS laundry_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundry_db;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE customers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL UNIQUE,
    address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    weight DECIMAL(7, 2) NOT NULL,
    price_per_kg INT UNSIGNED NOT NULL DEFAULT 15000,
    total_price BIGINT UNSIGNED NOT NULL DEFAULT 0,
    fulfillment_method ENUM('pickup', 'delivery') NOT NULL DEFAULT 'pickup',
    destination_address VARCHAR(500) NULL,
    service_type ENUM('regular', 'express') NOT NULL,
    notes TEXT NULL,
    category ENUM('ordinary', 'stain', 'color_bleed') NOT NULL DEFAULT 'ordinary',
    care_instructions VARCHAR(500) NULL,
    is_paid BOOLEAN NOT NULL DEFAULT FALSE,
    status ENUM('received', 'washing', 'ironing', 'ready', 'picked_up', 'cancelled') NOT NULL DEFAULT 'received',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX orders_status_paid_created_index (status, is_paid, created_at),
    CONSTRAINT orders_customer_id_foreign FOREIGN KEY (customer_id)
        REFERENCES customers (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token CHAR(64) NOT NULL UNIQUE,
    abilities TEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX personal_access_tokens_tokenable_type_tokenable_id_index (tokenable_type, tokenable_id)
) ENGINE=InnoDB;
