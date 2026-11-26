<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['message_manager_authenticated'])) {
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST'
        && isset($_POST['manager_password'])
        && hash_equals(MESSAGE_MANAGER_PASSWORD, (string) $_POST['manager_password'])
    ) {
        $_SESSION['message_manager_authenticated'] = true;
    } else {
        http_response_code(401);
        echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Message access | BookNest</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../style.css" rel="stylesheet"></head><body class="auth-section"><div class="container"><div class="auth-form mx-auto" style="max-width:460px;background:#fff;padding:35px;margin-top:70px"><h1 class="section-title">Messages <em>access</em></h1><p>Enter the message manager password to continue.</p><form method="post"><input class="form-control mb-3" type="password" name="manager_password" required placeholder="Manager password"><button class="btn btn-brown w-100">Continue</button></form><a class="text-link mt-3" href="../home.php">Back to website</a></div></div></body></html>';
        exit;
    }
}
