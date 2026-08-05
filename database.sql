-- ===================================================
-- STEP 1: Run this file first in phpMyAdmin / MySQL
-- It creates the database and the "patients" table
-- ===================================================

CREATE DATABASE IF NOT EXISTS patient_db;
USE patient_db;

CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    salutation VARCHAR(20)   NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    gender VARCHAR(20)   NOT NULL,
    dob DATE             NOT NULL,
    email VARCHAR(100)   NOT NULL,
    mobile VARCHAR(15)   NOT NULL,
    address VARCHAR(255) NOT NULL,
    state VARCHAR(50)    NOT NULL,
    district VARCHAR(50) NOT NULL
);
