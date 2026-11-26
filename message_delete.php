<?php
require_once 'db.php';

// Check admin login
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: home.php');
    exit;
}

// Allow deletion only through POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: messages.php');
    exit;
}

// Verify CSRF token
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die('Invalid request. Please try again.');
}

// Get message ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: messages.php');
    exit;
}

// Delete message
$stmt = $pdo->prepare("
    DELETE FROM contact_messages
    WHERE id = ?
");

$stmt->execute([$id]);

// Redirect to dashboard
header('Location: messages.php');
exit;
?>