<?php
/**
 * Check-out view: Process return and payment.
 */
include '../includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}
include '../controllers/TransactionController.php';
$transCtrl = new TransactionController();

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = $transCtrl->checkOut($_POST['no_form'], $_POST['discount'], $_POST['dp']);
    if ($result) {
        $message = 'Check-out berhasil! No Kov: ' . $result['noKov'] . ', Total: Rp' . $result['total'];
    } else {
        $message = 'No Form tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check-Out Hewan</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Check-Out Hewan</h1>
    <form method="post">
        <label>No Form: <input type="text" name="no_form" required></label><br>
        <label>Diskon: <input type="number" step="0.01" name="discount"></label><br>
        <label>DP: <input type="number" step="0.01" name="dp"></label><br>
        <button type="submit">Check-Out</button>
    </form>
    <p><?php echo $message; ?></p>
    <a href="transaction_menu.php">Kembali</a>
</body>
</html>