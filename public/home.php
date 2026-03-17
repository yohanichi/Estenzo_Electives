<?php
/**
 * Home Page
 * Main dashboard after login
 */
require __DIR__ . '/../config/config.php';

use App\Core\Auth;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireLogin();

$currentUser = $auth->getCurrentUser();
$username = $auth->getUsername();
$accountType = $auth->getAccountType();
$flash = $_SESSION['flash'] ?? null;
if ($flash) unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Encoding Module</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
            border: 1px solid #e0e0e0;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        
        .nav-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        
        a {
            display: inline-block;
            padding: 15px 30px;
            background: #718096;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        a:hover {
            transform: translateY(-2px);
            background: #4a5568;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }
        
        .section-label {
            color: #666;
            font-size: 0.9em;
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .user-info {
            text-align: left;
            margin-bottom: 20px;
            padding: 15px;
            background: #f7fafc;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }

        .logout-btn {
            background: #e53e3e;
            margin-top: 30px;
            padding: 10px 20px;
            font-size: 1em;
        }

        .logout-btn:hover {
            background: #c53030;
        }

        .flash {
            background: #fef5e7;
            border-left: 4px solid #f39c12;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            color: #b8860b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>School Encoding Module</h1>
        
        <?php if ($flash): ?>
            <div class="flash"><?php echo htmlspecialchars($flash); ?></div>
        <?php endif; ?>
        
        <div class="user-info">
            <div>Welcome, <strong><?php echo htmlspecialchars($username); ?></strong></div>
            <div style="font-size: 0.9em; color: #666; margin-top: 5px;">Role: <?php echo htmlspecialchars($accountType); ?></div>
        </div>

        <div class="nav-section">
            <div>
                <div class="section-label">Subjects</div>
                <a href="./subject/subject_list.php">Manage Subjects</a>
            </div>
            <div>
                <div class="section-label">Programs</div>
                <a href="./program/program_list.php">Manage Programs</a>
            </div>
            <div>
                <div class="section-label">Account</div>
                <a href="./change_password.php">Change Password</a>
            </div>
            <?php if ($accountType === 'admin'): ?>
            <div>
                <div class="section-label">Administration</div>
                <a href="./users/users_list.php">Manage Users</a>
            </div>
            <?php endif; ?>
        </div>

        <a href="./logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
