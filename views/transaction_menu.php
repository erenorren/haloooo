<?php
/**
 * Transaction menu view: Check-in and check-out.
 */
include '../includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Menu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Menu Transaksi</h1>
    <nav>
        <a href="check_in.php">Check-In Hewan</a>
        <a href="check_out.php">Check-Out Hewan</a>
        <a href="../views/main_menu.php">Kembali</a>
    </nav>
</body>
</html>