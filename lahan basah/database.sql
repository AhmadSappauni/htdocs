CREATE DATABASE lahan_basah;

USE lahan_basah;

CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question1 VARCHAR(255),
    question2 VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
