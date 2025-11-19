<?php
/**
 * Admin menu view: Manage data master.
 */
include '../includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}
include '../controllers/AdminController.php';
$adminCtrl = new AdminController();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Menu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Menu Admin</h1>
    <nav>
        <a href="manage_owners.php">Kelola Pemilik</a>
        <a href="manage_animals.php">Kelola Hewan</a>
        <a href="manage_packages.php">Kelola Paket</a>
        <a href="../views/main_menu.php">Kembali</a>
    </nav>
</body>
</html>