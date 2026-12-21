CREATE DATABASE IF NOT EXISTS blood_donor;
USE blood_donor;

CREATE TABLE IF NOT EXISTS donation_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donation_date DATE NOT NULL,
    hospital_name VARCHAR(100) NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    recipient_name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    contact VARCHAR(11) NOT NULL,
    available_date DATE NOT NULL,
    message VARCHAR(500) NOT NULL
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    message VARCHAR(500) NOT NULL
);

CREATE TABLE IF NOT EXISTS user_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    address VARCHAR(200) NOT NULL,
    district VARCHAR(50) NOT NULL,
    blood_group VARCHAR(5) NOT NULL
);
