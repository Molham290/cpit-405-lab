-- run once in the MariaDB client:  mysql -u root -p < setup.sql
CREATE DATABASE IF NOT EXISTS autoparts_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autoparts_db;

CREATE TABLE IF NOT EXISTS orders (
    id INT NOT NULL AUTO_INCREMENT,
    fullname VARCHAR(60) NOT NULL,
    phone CHAR(10) NOT NULL,
    email VARCHAR(100),
    city VARCHAR(20) NOT NULL,
    car_make VARCHAR(20) NOT NULL,
    car_year SMALLINT NOT NULL,
    tires TINYINT NOT NULL DEFAULT 0,
    oil TINYINT NOT NULL DEFAULT 0,
    sparkplugs TINYINT NOT NULL DEFAULT 0,
    brakepads TINYINT NOT NULL DEFAULT 0,
    battery TINYINT NOT NULL DEFAULT 0,
    delivery VARCHAR(10) NOT NULL,
    payment VARCHAR(10) NOT NULL,
    delivery_date DATE,
    notes VARCHAR(255),
    installation BOOLEAN NOT NULL DEFAULT false,
    total DECIMAL(8, 2) NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id)
);
