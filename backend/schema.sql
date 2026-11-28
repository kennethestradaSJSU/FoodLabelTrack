CREATE DATABASE IF NOT EXISTS foodlabeltrack
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE foodlabeltrack;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY users_email_unique (email)
);

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    barcode VARCHAR(14) NOT NULL,
    name VARCHAR(255) NOT NULL,
    brand VARCHAR(255) NOT NULL,
    ingredients TEXT,
    nutrients TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY products_user_barcode_unique (user_id, barcode),
    KEY products_user_id (user_id),
    CONSTRAINT products_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);
