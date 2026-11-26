<?php
require_once 'db.php';

// Check admin login
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: home.php');
    exit;
}


// Create CSRF token for secure actions
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


$page_title = 'Admin Dashboard | BookNest';

// Get all registered users
$user_query = $pdo->query("
    SELECT id, full_name, username, email, created_at
    FROM users
    ORDER BY created_at DESC
");

$users = $user_query->fetchAll();

// Get all contact messages
$message_query = $pdo->query("
    SELECT id, name, email, subject, message, created_at
    FROM contact_messages
    ORDER BY created_at DESC
");

$messages = $message_query->fetchAll();

// Count users and messages
$total_users = count($users);
$total_messages = count($messages);

// Load website header
require 'includes/header.php';
?>

<section class="section-pad">

    <div class="container">

        <!-- DASHBOARD HEADING -->
        <div class="section-heading">

            <div>
                <span class="eyebrow">BookNest Administration</span>

                <h1 class="section-title">
                    Admin <em>Dashboard</em>
                </h1>

                <p class="text-muted">
                    Manage registered users and contact messages.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                <a href="home.php" class="btn btn-outline-brown">
                    <i class="fa-solid fa-house me-2"></i>
                    Website
                </a>

                <a href="logout.php" class="btn btn-brown">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                    Logout
                </a>

            </div>

        </div>


        <!-- ADMIN INFORMATION -->
        <div class="alert alert-light border mb-4">

            <i class="fa-solid fa-user-shield me-2"></i>

            Logged in as Admin:
            <strong>
                <?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?>
            </strong>

        </div>


        <!-- DASHBOARD STATISTICS -->
        <div class="row g-4 mb-5">

            <div class="col-md-6">

                <div class="feature-card h-100">

                    <div class="feature-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <h3><?= $total_users ?></h3>

                    <p class="mb-0">
                        Registered Users
                    </p>

                </div>

            </div>


            <div class="col-md-6">

                <div class="feature-card h-100">

                    <div class="feature-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <h3><?= $total_messages ?></h3>

                    <p class="mb-0">
                        Contact Messages
                    </p>

                </div>

            </div>

        </div>


        <!-- REGISTERED USERS -->
        <div class="mb-5">

            <div class="section-heading">

                <div>
                    <span class="eyebrow">BookNest Members</span>

                    <h2 class="section-title">
                        Registered <em>Users</em>
                    </h2>
                </div>

            </div>


            <?php if (empty($users)): ?>

                <div class="alert alert-info">
                    No users have registered yet.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Registered On</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($users as $user): ?>

                                <tr>

                                    <td>
                                        <?= (int) $user['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user['full_name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user['username']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user['email']) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            Protected
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user['created_at']) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>


        <!-- CONTACT MESSAGES -->
        <div>

            <div class="section-heading">

                <div>
                    <span class="eyebrow">Messages from Visitors</span>

                    <h2 class="section-title">
                        Contact <em>Messages</em>
                    </h2>
                </div>

            </div>


            <?php if (empty($messages)): ?>

                <div class="alert alert-info">
                    No contact messages have been received yet.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($messages as $message): ?>

                                <tr>

                                    <td>
                                        <?= (int) $message['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($message['name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($message['email']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($message['subject']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($message['created_at']) ?>
                                    </td>

                                    <td class="text-nowrap">

                                        <a href="message_view.php?id=<?= (int) $message['id'] ?>"
                                            class="btn btn-sm btn-outline-brown">
                                            <i class="fa-solid fa-eye"></i>
                                            View
                                        </a>

                                        <a href="message_edit.php?id=<?= (int) $message['id'] ?>"
                                            class="btn btn-sm btn-outline-brown">
                                            <i class="fa-solid fa-pen"></i>
                                            Edit
                                        </a>

                                        <form action="message_delete.php" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this message?');">

                                            <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">

                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                            <button type="submit" class="btn btn-sm btn-outline-danger">

                                                <i class="fa-solid fa-trash"></i>
                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php require 'includes/footer.php'; ?>