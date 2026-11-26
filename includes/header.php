<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = $page_title ?? 'BookNest | A little world between pages';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?></title>
  <meta name="description" content="BookNest — discover stories, find your next favourite book, and make room for a little reading magic.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="home.php"><span class="brand-mark"><i class="fa-solid fa-book-open"></i></span>Book<span class="brand-dot">Nest</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link <?= $current_page==='home.php'?'active':'' ?>" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $current_page==='about.php'?'active':'' ?>" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link <?= $current_page==='books.php'?'active':'' ?>" href="books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link <?= $current_page==='contact.php'?'active':'' ?>" href="contact.php">Contact</a></li>
        <?php if (!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><span class="nav-link welcome-user">Hi, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Reader') ?></span></li>
          <li class="nav-item"><a class="btn btn-outline-brown nav-cta" href="logout.php">Log out</a></li>
        <?php else: ?>
          <li class="nav-item"><button class="nav-link auth-nav-btn" type="button" data-bs-toggle="modal" data-bs-target="#loginModal">Log in</button></li>
          <li class="nav-item"><button class="btn btn-brown nav-cta" type="button" data-bs-toggle="modal" data-bs-target="#registerModal">Join BookNest <i class="fa-solid fa-arrow-right ms-1"></i></button></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- LOGIN MODAL -->
<!-- LOGIN MODAL -->
<div class="modal fade auth-modal" id="loginModal" tabindex="-1"
     aria-labelledby="loginModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <span class="eyebrow mb-1">Welcome back</span>
                    <h5 class="modal-title" id="loginModalLabel">
                        Log in to BookNest
                    </h5>
                </div>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <?php if (!empty($_SESSION['auth_error']) &&
                    ($_SESSION['auth_error_type'] ?? '') === 'login'): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['auth_error']) ?>
                    </div>

                    <?php unset($_SESSION['auth_error'], $_SESSION['auth_error_type']); ?>

                <?php endif; ?>

                <form action="login.php" method="POST">

                    <input type="hidden" name="return_to"
                           value="<?= htmlspecialchars(basename($_SERVER['PHP_SELF'])) ?>">

                    <!-- Choose Login Type -->
                    <div class="mb-3">
                        <label class="form-label">Login as</label>

                        <select name="login_type" class="form-select" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <!-- Username or Email -->
                    <div class="mb-3">
                        <label class="form-label">Username or Email</label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Enter username or email"
                               required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>
                    </div>

                    <button type="submit" class="btn btn-brown w-100">
                        Log in
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>

                </form>

                <p class="auth-switch mb-0">
                    New to BookNest?
                    <button type="button" class="modal-switch"
                            data-bs-target="#registerModal">
                        Create an account
                    </button>
                </p>

            </div>
        </div>
    </div>
</div>
<!-- REGISTER MODAL -->
<div class="modal fade auth-modal" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><div><span class="eyebrow mb-1">A world of stories</span><h5 class="modal-title" id="registerModalLabel">Create your account</h5></div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body">
        <?php if (!empty($_SESSION['auth_error']) && ($_SESSION['auth_error_type'] ?? '') === 'register'): ?><div class="alert alert-danger"><?= htmlspecialchars($_SESSION['auth_error']) ?></div><?php unset($_SESSION['auth_error'], $_SESSION['auth_error_type']); endif; ?>
        <form action="register.php" method="POST">
          <input type="hidden" name="return_to" value="<?= htmlspecialchars(basename($_SERVER['PHP_SELF'])) ?>">
          <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="full_name" placeholder="Enter your full name" required autocomplete="name"></div>
          <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" placeholder="Choose a username" required autocomplete="username"></div>
          <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" placeholder="Enter your email" required autocomplete="email"></div>
          <div class="mb-3"><label class="form-label">Password <small>(at least 6 characters)</small></label><input class="form-control" type="password" name="password" minlength="6" placeholder="Create a password" required autocomplete="new-password"></div>
          <button type="submit" class="btn btn-brown w-100">Create account <i class="fa-solid fa-arrow-right ms-2"></i></button>
        </form>
        <p class="auth-switch mb-0">Already a member? <button type="button" class="modal-switch" data-bs-target="#loginModal">Log in</button></p>
      </div>
    </div>
  </div>
</div>

<main>
