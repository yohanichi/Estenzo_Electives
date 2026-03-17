<?php
/**
 * Login Page
 * Entry point for application
 */
require __DIR__ . '/../config/config.php';

use App\Core\Auth;
use App\Core\SessionManager;
use App\Helpers\Redirect;

$session = SessionManager::getInstance();
$auth = new Auth();

// If already logged in, redirect to home
if ($auth->isLoggedIn()) {
    Redirect::to('./home.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required.';
    } elseif ($auth->login($username, $password)) {
        $redirect = $_GET['redirect'] ?? 'home.php';
        Redirect::to('./' . $redirect);
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>
    body { font-family: Arial, Helvetica, sans-serif; background:#f5f5f5; padding:40px }
    .box { max-width:400px;margin:0 auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.1)}
    input[type=text], input[type=password] { width:100%;padding:8px;margin:8px 0;border:1px solid #ccc;border-radius:4px;box-sizing:border-box }
    .btn { background:#667eea;color:#fff;padding:10px 16px;border:none;border-radius:4px;cursor:pointer;width:100%;font-weight:600 }
    .btn:hover { background:#5568d3 }
    .error { color:#c53030;margin-bottom:10px }
    </style>
</head>
<body>
    <div class="box">
        <h2>Login</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <div style="margin-top:10px">
                <button class="btn" type="submit">Login</button>
            </div>
        </form>
    </div>
</body>
</html>
