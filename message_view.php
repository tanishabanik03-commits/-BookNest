<?php
require_once 'db.php';

// Check admin login
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: home.php');
    exit;
}

// Get message ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: messages.php');
    exit;
}

// Fetch message from database
$stmt = $pdo->prepare("
    SELECT id, name, email, subject, message, created_at
    FROM contact_messages
    WHERE id = ?
");

$stmt->execute([$id]);
$message = $stmt->fetch();

// If message does not exist
if (!$message) {
    header('Location: messages.php');
    exit;
}

$page_title = 'View Message | BookNest';

require 'includes/header.php';
?>

<section class="section-pad">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="eyebrow">BookNest Administration</span>
                <h1 class="section-title">
                    View <em>Message</em>
                </h1>
            </div>

            <a href="messages.php" class="btn btn-outline-brown">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Back to Dashboard
            </a>
        </div>

        <div class="feature-card">

            <h3 class="mb-4">
                <?= htmlspecialchars($message['subject']) ?>
            </h3>

            <div class="mb-3">
                <strong>Message ID:</strong>
                <?= (int) $message['id'] ?>
            </div>

            <div class="mb-3">
                <strong>Name:</strong>
                <?= htmlspecialchars($message['name']) ?>
            </div>

            <div class="mb-3">
                <strong>Email:</strong>
                <?= htmlspecialchars($message['email']) ?>
            </div>

            <div class="mb-3">
                <strong>Date:</strong>
                <?= htmlspecialchars($message['created_at']) ?>
            </div>

            <hr>

            <h5>Message</h5>

            <div class="message-content">
                <?= nl2br(htmlspecialchars($message['message'])) ?>
            </div>

            <div class="mt-4 d-flex gap-2 flex-wrap">

                <a href="message_edit.php?id=<?= (int) $message['id'] ?>"
                   class="btn btn-brown">
                    <i class="fa-solid fa-pen me-2"></i>
                    Edit Message
                </a>

                <a href="messages.php"
                   class="btn btn-outline-brown">
                    Back to Messages
                </a>

            </div>

        </div>

    </div>
</section>

<?php require 'includes/footer.php'; ?>