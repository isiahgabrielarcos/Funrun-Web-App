CREATE DATABASE IF NOT EXISTS funrun;
USE funrun;

CREATE TABLE IF NOT EXISTS participants (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    fullname   VARCHAR(100) NOT NULL,
    birthday   DATE         NOT NULL,
    gender     VARCHAR(10)  NOT NULL,
    email      VARCHAR(100) NOT NULL,
    contact_no VARCHAR(20)  NOT NULL
);
