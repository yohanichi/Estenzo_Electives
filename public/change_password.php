<?php
/**
 * Change Password Page
 */
require __DIR__ . '/../config/config.php';

use App\Core\Auth;
use App\Core\Database;
use App\Models\User;
use App\Helpers\Validator;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireLogin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_new_password'] ?? '';

    if (!Validator::required($current) || !Validator::required($new) || !Validator::required($confirm)) {
        $errors[] = 'All fields are required.';
    }
    
    if (!Validator::passwordStrength($new)) {
        $errors[] = 'New password must be at least 6 characters.';
    }
    
    if (!Validator::matches($new, $confirm)) {
        $errors[] = 'New passwords do not match.';
    }

    if (empty($errors)) {
        $userId = $auth->getUserId();
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (!Validator::verifyPassword($current, $row['password'])) {
                $errors[] = 'Current password is incorrect.';
            } else {
                $hash = Validator::hashPassword($new);
                $now = date('Y-m-d H:i:s');
                
                if (User::updatePassword($userId, $hash)) {
                    Redirect::withSuccess('./home.php', 'Password changed successfully!');
                } else {
                    $errors[] = 'Database error while updating password.';
                }
            }
        } else {
            $errors[] = 'User not found.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .nav-top {
            margin-bottom: 20px;
        }
        
        .btn-home {
            display: inline-block;
            padding: 8px 15px;
            background: #718096;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            font-size: 0.9em;
            transition: background 0.3s;
        }
        
        .btn-home:hover {
            background: #4a5568;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 1.8em;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 1em;
        }
        
        input[type=password] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1em;
            box-sizing: border-box;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }
        
        .btn-submit {
            background: #48bb78;
            color: white;
        }
        
        .btn-submit:hover {
            background: #38a169;
        }
        
        .btn-cancel {
            background: #e2e8f0;
            color: #2d3748;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-cancel:hover {
            background: #cbd5e0;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background: #fed7d7;
            color: #c53030;
            border-left: 4px solid #c53030;
        }
        
        .alert ul {
            list-style: disc inside;
            margin-left: 10px;
        }

        .alert li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="./home.php" class="btn-home">← Back to Home</a>
        </div>
        
        <h1>Change Password</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <label>Current Password</label>
            <input type="password" name="current_password" required>

            <label>New Password</label>
            <input type="password" name="new_password" required>

            <label>Confirm New Password</label>
            <input type="password" name="confirm_new_password" required>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">Change Password</button>
                <a href="./home.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
