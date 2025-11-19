<?php
/**
 * Controller for transaction processes: check-in/out.
 */
include '../models/Registration.php';
include '../models/ReturnTransaction.php';
include '../includes/Database.php';

class TransactionController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Check-in: Create registration
    public function checkIn($animalId, $packageCode, $checkInDate, $duration, $roomNo) {
        $noForm = 'F-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $stmt = $this->db->prepare("INSERT INTO registrations (no_form, animal_id, package_code, check_in_date, duration, room_no) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$noForm, $animalId, $packageCode, $checkInDate, $duration, $roomNo]);
        return $noForm;
    }

    // Check-out: Process return and calculate total
    public function checkOut($noForm, $discount = 0, $dp = 0) {
        // Get registration details
        $stmt = $this->db->prepare("SELECT r.*, p.price FROM registrations r JOIN packages p ON r.package_code = p.code WHERE r.no_form = ?");
        $stmt->execute([$noForm]);
        $reg = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reg) return false;

        $total = ($reg['price'] * $reg['duration']) - $discount - $dp;
        $noKov = 'K-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $returnDate = date('Y-m-d');

        // Insert return transaction
        $stmt2 = $this->db->prepare("INSERT INTO return_transactions (no_kov, registration_no_form, discount, dp, total, return_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->execute([$noKov, $noForm, $discount, $dp, $total, $returnDate]);

        return ['noKov' => $noKov, 'total' => $total];
    }
}
?>