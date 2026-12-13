CREATE TABLE etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    niveau VARCHAR(20) NOT NULL,
    note DECIMAL(4,2)
);
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    pwd VARCHAR(30) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);
INSERT INTO users (nom, email, pwd, role) VALUES ('ahmed','ahmed@gmail.com', 'Admin123', 'admin'),
('sarah','sarah@gmail.com', 'sarah123', 'user');
