<?php
include '../includes/session.php';
include '../controllers/AdminController.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $adminCtrl = new AdminController();
    if ($adminCtrl->login($_POST['username'], $_POST['password'])) {
        header('Location: main_menu.php');  // Diperbaiki: tanpa ../
        exit;
    } else {
        $message = 'Login gagal!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Login Admin</h1>
    <form method="post">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <button type="submit">Login</button>
    </form>
    <p><?php echo $message; ?></p>
</body>
</html>