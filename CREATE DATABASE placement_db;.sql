CREATE DATABASE placement_db;

USE placement_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    register_number VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL

);
