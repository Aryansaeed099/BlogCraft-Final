-- Optional reference schema only; use artisan migrate for actual setup.
CREATE DATABASE IF NOT EXISTS blogcraft CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blogcraft;
CREATE TABLE users (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, api_token_hash VARCHAR(64) NULL UNIQUE, created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL);
CREATE TABLE posts (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id BIGINT UNSIGNED NOT NULL, title VARCHAR(255) NOT NULL, category VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, INDEX(category,created_at), INDEX(user_id,created_at), INDEX(created_at));
