-- Slaptažodžių generatorius ir saugykla: DB struktūra
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS slaptazodziu_saugykla CHARACTER SET utf8mb4 COLLATE utf8mb4_lithuanian_ci;
USE slaptazodziu_saugykla;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,          -- password_hash() rezultatas
    encrypted_key TEXT         NOT NULL,          -- AES užkoduotas RAKTAS (raktas = PLAIN slaptažodis)
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS passwords (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id            INT UNSIGNED NOT NULL,
    title              VARCHAR(100) NOT NULL,     -- svetainė / programa
    encrypted_password TEXT         NOT NULL,     -- AES užkoduotas slaptažodis (raktas = vartotojo RAKTAS)
    created_at         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_passwords_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_passwords_user (user_id)
) ENGINE=InnoDB;
