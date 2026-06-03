-- Employee IMS Database Setup
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS employee_ims CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE employee_ims;

-- Sites Table
CREATE TABLE IF NOT EXISTS sites (
    site_id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Roles Table
CREATE TABLE IF NOT EXISTS roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Shifts Table
CREATE TABLE IF NOT EXISTS shifts (
    shift_id INT AUTO_INCREMENT PRIMARY KEY,
    shift_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Employees Table
CREATE TABLE IF NOT EXISTS employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100) DEFAULT NULL,
    last_name VARCHAR(100) NOT NULL,
    site_id INT NOT NULL,
    role_id INT NOT NULL,
    shift_id INT NOT NULL,
    status ENUM('Active','Inactive','Resigned','Leave') NOT NULL DEFAULT 'Active',
    photo VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(site_id) ON UPDATE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(role_id) ON UPDATE CASCADE,
    FOREIGN KEY (shift_id) REFERENCES shifts(shift_id) ON UPDATE CASCADE
);

-- If upgrading existing install, add photo column safely
ALTER TABLE employees ADD COLUMN IF NOT EXISTS photo VARCHAR(255) DEFAULT NULL;

-- Seed: Sites
INSERT INTO sites (site_name) VALUES ('Manila'), ('Cavite'), ('Cebu') ON DUPLICATE KEY UPDATE site_name = site_name;

-- Seed: Roles
INSERT INTO roles (role_name) VALUES ('HR'), ('Supervisor'), ('Team Lead'), ('Operator'), ('Admin') ON DUPLICATE KEY UPDATE role_name = role_name;

-- Seed: Shifts
INSERT INTO shifts (shift_name) VALUES ('Morning'), ('Mid'), ('Night') ON DUPLICATE KEY UPDATE shift_name = shift_name;

-- Seed: Sample Employees
INSERT INTO employees (first_name, middle_name, last_name, site_id, role_id, shift_id, status) VALUES
('Juan', 'Santos', 'Dela Cruz', 1, 3, 1, 'Active'),
('Maria', 'Lopez', 'Reyes', 2, 1, 2, 'Active'),
('Pedro', NULL, 'Garcia', 3, 2, 3, 'Inactive'),
('Ana', 'Cruz', 'Mendoza', 1, 5, 1, 'Active'),
('Carlos', 'Bautista', 'Torres', 2, 4, 2, 'Leave'),
('Rosa', NULL, 'Villanueva', 3, 3, 3, 'Active'),
('Miguel', 'Ramos', 'Castillo', 1, 1, 1, 'Active'),
('Lucia', 'Flores', 'Morales', 2, 4, 2, 'Resigned'),
('Antonio', NULL, 'Navarro', 3, 2, 3, 'Active'),
('Sofia', 'Rivera', 'Gonzales', 1, 5, 1, 'Active');
