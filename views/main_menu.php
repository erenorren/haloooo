<?php
/**
 * Main menu view: Entry point after login or initial access.
 */
include 'includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: views/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pet Boarding System - Main Menu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Sistem Penitipan Hewan</h1>
    <nav>
        <a href="views/admin_menu.php">Menu Admin</a>
        <a href="views/transaction_menu.php">Menu Transaksi</a>
        <a href="?logout=1">Logout</a>
    </nav>
    <?php
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: views/login.php');
    }
    ?>
</body>
</html>