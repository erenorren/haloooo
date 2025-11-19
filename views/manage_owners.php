<?php
/**
 * Manage owners view: CRUD for owners.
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
    if ($adminCtrl->addOwner($_POST['name'], $_POST['phone'])) {
        $message = 'Pemilik berhasil ditambahkan!';
    } else {
        $message = 'Gagal menambahkan pemilik!';
    }
}
$owners = $adminCtrl->getAllOwners();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pemilik</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Kelola Pemilik Hewan</h1>
    <form method="post">
        <label>Nama: <input type="text" name="name" required></label><br>
        <label>Telepon: <input type="text" name="phone" required></label><br>
        <button type="submit">Tambah</button>
    </form>
    <p><?php echo $message; ?></p>
    <h2>Daftar Pemilik</h2>
    <ul>
        <?php foreach ($owners as $owner): ?>
            <li><?php echo $owner['name'] . ' - ' . $owner['phone']; ?></li>
        <?php endforeach; ?>
    </ul>
    <a href="admin_menu.php">Kembali</a>
</body>
</html>