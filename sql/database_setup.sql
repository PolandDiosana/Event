-- ============================================
-- EVENTS REGISTRATION SYSTEM DATABASE SETUP
-- ============================================
-- This file creates the database and all required tables
-- Run this in phpMyAdmin or MySQL command line

-- Create Database
CREATE DATABASE IF NOT EXISTS events_registration_db;
USE events_registration_db;

-- ============================================
-- TABLE 1: EVENTS TABLE
-- ============================================
-- Stores information about events
CREATE TABLE IF NOT EXISTS events (
    evCode INT PRIMARY KEY AUTO_INCREMENT,
    evName TEXT NOT NULL,
    evDate DATE NOT NULL,
    evVenue TEXT NOT NULL,
    evRFee DECIMAL(10, 2) NOT NULL
);

-- ============================================
-- TABLE 2: PARTICIPANTS TABLE
-- ============================================
-- Stores information about participants
CREATE TABLE IF NOT EXISTS participants (
    partID INT PRIMARY KEY AUTO_INCREMENT,
    evCode INT NOT NULL,
    partFName TEXT NOT NULL,
    partLName TEXT NOT NULL,
    partDRate DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (evCode) REFERENCES events(evCode) ON DELETE CASCADE
);

-- ============================================
-- TABLE 3: REGISTRATION TABLE
-- ============================================
-- Stores registration transactions
CREATE TABLE IF NOT EXISTS registration (
    regCode INT PRIMARY KEY AUTO_INCREMENT,
    partID INT NOT NULL,
    regDate DATE NOT NULL,
    regFPaid DECIMAL(10, 2) NOT NULL,
    regPMode TEXT NOT NULL,
    FOREIGN KEY (partID) REFERENCES participants(partID) ON DELETE CASCADE
);

-- ============================================
-- SAMPLE DATA (Optional - for testing)
-- ============================================
-- Insert sample events
INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES
('Web Development Workshop', '2024-11-15', 'UC Main Campus', 500.00),
('Mobile App Development', '2024-11-20', 'UC Main Campus', 750.00),
('Database Management Seminar', '2024-11-25', 'UC Main Campus', 400.00);

-- Insert sample participants
INSERT INTO participants (evCode, partFName, partLName, partDRate) VALUES
(1, 'John', 'Doe', 10.00),
(1, 'Jane', 'Smith', 5.00),
(2, 'Bob', 'Johnson', 15.00);

-- Insert sample registrations
INSERT INTO registration (partID, regDate, regFPaid, regPMode) VALUES
(1, '2024-10-30', 490.00, 'Card'),
(2, '2024-10-31', 495.00, 'Cash'),
(3, '2024-11-01', 637.50, 'Card');

