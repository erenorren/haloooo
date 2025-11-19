<?php
/**
 * Manage packages view: CRUD for packages.
 */
include '../includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}
include '../controllers/AdminController.php';
$adminCtrl = new AdminController();

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($adminCtrl->addPackage($_POST['code'], $_POST['name'], $_POST['price'])) {
        $message = 'Paket berhasil ditambahkan!';
    } else {
        $message = 'Gagal menambahkan paket!';
    }
}
$packages = $adminCtrl->getAllPackages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Paket</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Kelola Paket Layanan</h1>
    <form method="post">
        <label>Kode: <input type="text" name="code" required></label><br>
        <label>Nama: <input type="text" name="name" required></label><br>
        <label>Harga: <input type="number" step="0.01" name="price" required></label><br>
        <button type="submit">Tambah</button>
    </form>
    <p><?php echo $message; ?></p>
    <h2>Daftar Paket</h2>
    <ul>
        <?php foreach ($packages as $pkg): ?>
            <li><?php echo $pkg['code'] . ' - ' . $pkg['name'] . ' - Rp' . $pkg['price']; ?></li>
        <?php endforeach; ?>
    </ul>
    <a href="admin_menu.php">Kembali</a>
</body>
</html>