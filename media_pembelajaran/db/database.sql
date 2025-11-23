CREATE DATABASE media_pembelajaran;

USE media_pembelajaran;

CREATE TABLE materi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE submateri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    materi_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    FOREIGN KEY (materi_id) REFERENCES materi(id)
);

CREATE TABLE quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submateri_id INT NOT NULL,
    question TEXT NOT NULL,
    answer VARCHAR(255) NOT NULL,
    option1 VARCHAR(255) NOT NULL,
    option2 VARCHAR(255) NOT NULL,
    option3 VARCHAR(255) NOT NULL,
    option4 VARCHAR(255) NOT NULL,
    FOREIGN KEY (submateri_id) REFERENCES submateri(id)
);
