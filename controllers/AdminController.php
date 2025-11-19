<?php
/**
 * Controller for admin features: login, manage data master.
 */
include '../models/Owner.php';
include '../models/Animal.php';
include '../models/Package.php';
include '../includes/Database.php';

class AdminController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Login (simple check)
    public function login($username, $password) {
        // Dummy login: username='admin', password='admin'
        if ($username == 'admin' && $password == 'admin') {
            $_SESSION['admin_logged_in'] = true;
            return true;
        }
        return false;
    }

    // CRUD for Owners
    public function getAllOwners() {
        $stmt = $this->db->query("SELECT * FROM owners");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addOwner($name, $phone) {
        $stmt = $this->db->prepare("INSERT INTO owners (name, phone) VALUES (?, ?)");
        return $stmt->execute([$name, $phone]);
    }

    // Similar for Animals and Packages (add methods as needed)
    public function getAllPackages() {
        $stmt = $this->db->query("SELECT * FROM packages");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addPackage($code, $name, $price) {
        $stmt = $this->db->prepare("INSERT INTO packages (code, name, price) VALUES (?, ?, ?)");
        return $stmt->execute([$code, $name, $price]);
    }
}
?>