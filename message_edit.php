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

// Fetch message
$stmt = $pdo->prepare("
    SELECT id, name, email, subject, message, created_at
    FROM contact_messages
    WHERE id = ?
");

$stmt->execute([$id]);
$message = $stmt->fetch();

if (!$message) {
    header('Location: messages.php');
    exit;
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Invalid request. Please try again.';
    } else {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message_text = trim($_POST['message'] ?? '');

        // Validate fields
        if (
            $name === '' ||
            $email === '' ||
            $subject === '' ||
            $message_text === ''
        ) {
            $error = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {

            // Update message
            $update = $pdo->prepare("
                UPDATE contact_messages
                SET name = ?, email = ?, subject = ?, message = ?
                WHERE id = ?
            ");

            $update->execute([
                $name,
                $email,
                $subject,
                $message_text,
                $id
            ]);

            header('Location: message_view.php?id=' . $id);
            exit;
        }

        // Keep entered values if validation fails
        $message['name'] = $name;
        $message['email'] = $email;
        $message['subject'] = $subject;
        $message['message'] = $message_text;
    }
}

$page_title = 'Edit Message | BookNest';

require 'includes/header.php';
?>

<section class="section-pad">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="eyebrow">BookNest Administration</span>
                <h1 class="section-title">
                    Edit <em>Message</em>
                </h1>
            </div>

            <a href="messages.php" class="btn btn-outline-brown">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Back to Dashboard
            </a>
        </div>

        <div class="feature-card">

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="message_edit.php?id=<?= (int) $id ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($message['name']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($message['email']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text"
                           name="subject"
                           class="form-control"
                           value="<?= htmlspecialchars($message['subject']) ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Message</label>
                    <textarea name="message"
                              class="form-control"
                              rows="6"
                              required><?= htmlspecialchars($message['message']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-brown">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Save Changes
                </button>

                <a href="message_view.php?id=<?= (int) $id ?>"
                   class="btn btn-outline-brown ms-2">
                    Cancel
                </a>

            </form>

        </div>

    </div>
</section>

<?php require 'includes/footer.php'; ?>
