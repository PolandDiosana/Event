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
