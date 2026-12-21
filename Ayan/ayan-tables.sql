CREATE DATABASE IF NOT EXISTS blood_donor_finder_system;
USE blood_donor_finder_system;

CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    blood VARCHAR(3) NOT NULL,
    district VARCHAR(50) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    last_donation DATE NOT NULL,
    verified TINYINT(1) NOT NULL DEFAULT 1,
    blocked TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient VARCHAR(100) NOT NULL,
    blood VARCHAR(3) NOT NULL,
    hospital VARCHAR(150) NOT NULL,
    district VARCHAR(50) NOT NULL,
    date_needed DATE NOT NULL,
    units INT NOT NULL,
    contact VARCHAR(11) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending'
);

CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    blood VARCHAR(3) NOT NULL
);

CREATE TABLE IF NOT EXISTS hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    district VARCHAR(50) NOT NULL,
    phone VARCHAR(11) NOT NULL
);

CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS camps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    district VARCHAR(50) NOT NULL,
    camp_date DATE NOT NULL
);

-- Mock-data to be changed after merging

INSERT INTO donors (name, blood, district, phone, last_donation, verified) VALUES
('Rahim Uddin', 'A+', 'Dhaka', '01711111111', '2026-07-10', 1),
('Karim Hossain', 'B+', 'Chattogram', '01822222222', '2026-08-02', 1),
('Salma Akter', 'O+', 'Dhaka', '01933333333', '2026-06-15', 1),
('Tanvir Ahmed', 'AB+', 'Sylhet', '01644444444', '2026-09-20', 0),
('Nusrat Jahan', 'A-', 'Khulna', '01555555555', '2026-05-28', 1),
('Arif Billah', 'O-', 'Dhaka', '01366666666', '2026-08-25', 1),
('Mitu Rahman', 'B-', 'Rajshahi', '01477777777', '2026-07-30', 0),
('Sakib Hasan', 'AB-', 'Barishal', '01788888888', '2026-06-05', 1);

INSERT INTO requests (patient, blood, hospital, district, date_needed, units, contact, status) VALUES
('Patient A', 'A+', 'Dhaka Medical College', 'Dhaka', '2026-11-18', 2, '01700000001', 'Pending'),
('Patient B', 'O-', 'Chattogram Medical College', 'Chattogram', '2026-11-17', 1, '01700000002', 'Pending'),
('Patient C', 'B+', 'Sylhet MAG Osmani Medical', 'Sylhet', '2026-11-19', 3, '01700000003', 'Pending'),
('Patient D', 'AB+', 'Khulna Medical College', 'Khulna', '2026-11-20', 2, '01700000004', 'Fulfilled'),
('Patient E', 'O+', 'Rajshahi Medical College', 'Rajshahi', '2026-11-18', 1, '01700000005', 'Pending');

INSERT INTO announcements (title, message) VALUES
('Urgent: O Negative Blood Needed', 'We urgently need O negative blood donors. Please contact us if you can donate.'),
('Thank You to Our Donors', 'Thank you to everyone who donated blood this month. Your kindness saves lives.');

INSERT INTO camps (name, district, camp_date) VALUES
('Dhaka Blood Donation Camp', 'Dhaka', '2026-12-05'),
('Chattogram Blood Donation Camp', 'Chattogram', '2026-12-12');
