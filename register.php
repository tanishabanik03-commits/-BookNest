<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: home.php');
    exit;
}
$return = basename($_POST['return_to'] ?? 'home.php');
$allowed = ['home.php', 'about.php', 'books.php', 'contact.php'];
if (!in_array($return, $allowed, true))
    $return = 'home.php';
$name = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
$error = '';
if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
    $error = 'Please complete all fields. Password must be at least 6 characters.';
} else {
    $check = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
    $check->execute([$username, $email]);
    if ($check->fetch())
        $error = 'Username or email already exists.';
    else {
        $stmt = $pdo->prepare('INSERT INTO users(full_name, username, email, password) VALUES(?,?,?,?)');
        $stmt->execute([$name, $username, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['full_name'] = $name;
        header('Location: ' . $return);
        exit;
    }
}
$_SESSION['auth_error'] = $error;
$_SESSION['auth_error_type'] = 'register';
header('Location: ' . $return . '?modal=register');
exit;
?>