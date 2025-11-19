<?php
/**
 * Setup script to create database and tables.
 * Run this once to initialize the database.
 */
include 'Database.php';

$db = Database::getInstance()->getConnection();

try {
    // Create database if not exists
    $db->exec("CREATE DATABASE IF NOT EXISTS pet_boarding");
    $db->exec("USE pet_boarding");

    // Create tables
    $db->exec("CREATE TABLE IF NOT EXISTS owners (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        phone VARCHAR(20) NOT NULL
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS animals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        type VARCHAR(255) NOT NULL,
        owner_id INT,
        FOREIGN KEY (owner_id) REFERENCES owners(id)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS packages (
        code VARCHAR(10) PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS registrations (
        no_form VARCHAR(20) PRIMARY KEY,
        animal_id INT,
        package_code VARCHAR(10),
        check_in_date DATE NOT NULL,
        duration INT NOT NULL,
        room_no VARCHAR(10) NOT NULL,
        FOREIGN KEY (animal_id) REFERENCES animals(id),
        FOREIGN KEY (package_code) REFERENCES packages(code)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS return_transactions (
        no_kov VARCHAR(20) PRIMARY KEY,
        registration_no_form VARCHAR(20),
        discount DECIMAL(10,2) DEFAULT 0,
        dp DECIMAL(10,2) DEFAULT 0,
        total DECIMAL(10,2) NOT NULL,
        return_date DATE NOT NULL,
        FOREIGN KEY (registration_no_form) REFERENCES registrations(no_form)
    )");

    // Insert sample packages
    $db->exec("INSERT IGNORE INTO packages (code, name, price) VALUES
        ('P001', 'Paket Harian', 50000),
        ('L001', 'Grooming Sehat', 60000),
        ('B001', 'Paket Harian + Grooming', 100000)");

    echo "Database setup complete.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>