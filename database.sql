DROP DATABASE IF EXISTS `starships info`;

CREATE DATABASE `starships info`;

USE `starships info`;

CREATE TABLE factions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);

INSERT INTO factions (name) VALUES
('Galactic Republic'),
('Galactic Empire'),
('Rebel Alliance'),
('Separatists'),
('Other');

CREATE TABLE starships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    model VARCHAR(255),
    manufacturer VARCHAR(255),
    crew VARCHAR(50),
    passengers VARCHAR(50),
    starship_class VARCHAR(255),
    faction_id INT,
    FOREIGN KEY (faction_id) REFERENCES factions(id)
);

ALTER TABLE starships ADD image VARCHAR(255);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255)
);