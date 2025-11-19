<?php
/**
 * Manage animals view: CRUD for animals (simplified, add full CRUD as needed).
 */
include '../includes/session.php';
if (!$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}
include '../controllers/AdminController.php';
$adminCtrl = new AdminController();

// Simplified: Assume add animal with owner selection
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add logic for adding animal (extend AdminController)
    $message = 'Fitur tambah hewan belum lengkap - tambahkan di AdminController.';
}
$owners = $adminCtrl->getAllOwners();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Hewan</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Kelola Hewan</h1>
    <form method="post">
        <label>Nama Hewan: <input type="text" name="name" required></label><br>
        <label>Jenis: <input type="text" name="type" required></label><br>
        <label>Pemilik: <select name="owner_id" required>
            <?php foreach ($owners as $owner): ?>
                <option value="<?php echo $owner['id']; ?>"><?php echo $owner['name']; ?></option>
            <?php endforeach; ?>
        </select></label><br>
        <button type="submit">Tambah</button>
    </form>
    <p><?php echo $message; ?></p>
    <a href="admin_menu.php">Kembali</a>
</body>
</html>