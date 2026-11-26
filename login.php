<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: home.php');
    exit;
}

// Where to return after login
$return = basename($_POST['return_to'] ?? 'home.php');

$allowed_pages = [
    'home.php',
    'about.php',
    'books.php',
    'contact.php'
];

if (!in_array($return, $allowed_pages, true)) {
    $return = 'home.php';
}

// Login form data
$login_type = $_POST['login_type'] ?? 'user';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

/* =========================
   ADMIN LOGIN
========================= */

if ($login_type === 'admin') {

    // Admin credentials
    $admin_username = 'admin';
    $admin_password = '123';

    if (
        $username === $admin_username &&
        $password === $admin_password
    ) {
        session_regenerate_id(true);

        // Clear normal user session
        unset($_SESSION['user_id']);
        unset($_SESSION['full_name']);

        // Set admin session
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin_username;

        // Open messages page directly
        header('Location: messages.php');
        exit;
    }

    // Admin login failed
    $_SESSION['auth_error'] = 'Incorrect admin username or password.';
    $_SESSION['auth_error_type'] = 'login';

    header('Location: ' . $return . '?modal=login');
    exit;
}

/* =========================
   USER LOGIN
========================= */

// Find user by username or email
$stmt = $pdo->prepare(
    'SELECT id, full_name, username, email, password
     FROM users
     WHERE username = ? OR email = ?'
);

$stmt->execute([$username, $username]);

$user = $stmt->fetch();

// Verify user password
if ($user && password_verify($password, $user['password'])) {

    session_regenerate_id(true);

    // Clear admin session
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_username']);

    // Set user session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];

    // Redirect user to the previous page
    header('Location: ' . $return);
    exit;
}

// User login failed
$_SESSION['auth_error'] = 'Incorrect username/email or password. Please try again.';
$_SESSION['auth_error_type'] = 'login';

header('Location: ' . $return . '?modal=login');
exit;
?>