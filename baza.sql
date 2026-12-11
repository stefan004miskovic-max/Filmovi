CREATE DATABASE IF NOT EXISTS filmovi
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE filmovi;

CREATE TABLE filmovi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(100) NOT NULL,
    zanr VARCHAR(50) NOT NULL,
    godina INT NOT NULL,
    ocena INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE istorija (
    id INT AUTO_INCREMENT PRIMARY KEY,
    film_id INT NOT NULL,
    opis VARCHAR(150) NOT NULL,
    datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (film_id) REFERENCES filmovi(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO filmovi (naziv, zanr, godina, ocena) VALUES
('The Matrix', 'Naucna fantastika', 1999, 9),
('Inception', 'Triler', 2010, 9),
('The Dark Knight', 'Akcija', 2008, 10);