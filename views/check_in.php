<?php
/**
 * Check-in view: Register animal for boarding.
 */
include '../includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}
include '../controllers/TransactionController.php';
include '../controllers/AdminController.php';
$transCtrl = new TransactionController();
$adminCtrl = new AdminController();

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $noForm = $transCtrl->checkIn($_POST['animal_id'], $_POST['package_code'], $_POST['check_in_date'], $_POST['duration'], $_POST['room_no']);
    $message = 'Check-in berhasil! No Form: ' . $noForm;
}
$packages = $adminCtrl->getAllPackages();
// Assume animals are listed (extend as needed)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check-In Hewan</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Check-In Hewan</h1>
    <form method="post">
        <label>ID Hewan: <input type="number" name="animal_id" required></label><br>
        <label>Kode Paket: <select name="package_code" required>
            <?php foreach ($packages as $pkg): ?>
                <option value="<?php echo $pkg['code']; ?>"><?php echo $pkg['name']; ?></option>
            <?php endforeach; ?>
        </select></label><br>
        <label>Tanggal Check-In: <input type="date" name="check_in_date" required></label><br>
        <label>Durasi (hari): <input type="number" name="duration" required></label><br>
        <label>No Kamar: <input type="text" name="room_no" required></label><br>
        <button type="submit">Check-In</button>
    </form>
    <p><?php echo $message; ?></p>
    <a href="transaction_menu.php">Kembali</a>
</body>
</html>