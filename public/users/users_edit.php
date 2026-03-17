<?php
/**
 * Users Edit Page
 */
require __DIR__ . '/../../config/config.php';

use App\Core\Auth;
use App\Models\User;
use App\Helpers\Validator;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    Redirect::withError('./users_list.php', 'Invalid user ID');
}

$user = User::findById($id);
if (!$user) {
    Redirect::withError('./users_list.php', 'User not found');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $accountType = $_POST['account_type'] ?? '';
    $validTypes = [ROLE_ADMIN, ROLE_ADMIN_STAFF, 'teacher', 'student'];

    if (!Validator::required($username)) {
        $errors[] = 'Username is required.';
    }
    
    if (!in_array($accountType, $validTypes, true)) {
        $errors[] = 'Invalid account type.';
    }

    if (User::existsUsername($username, $id)) {
        $errors[] = 'Username already exists.';
    }

    if (empty($errors)) {
        if (User::update($id, $username, $accountType, null, null)) {
            Redirect::withSuccess('./users_list.php', 'User updated successfully!');
        } else {
            $errors[] = 'Database error while updating user.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
        
        input[type=text], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1em;
            box-sizing: border-box;
        }
        
        input:focus, select:focus {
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
            background: #4299e1;
            color: white;
        }
        
        .btn-submit:hover {
            background: #3182ce;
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
            <a href="./users_list.php" class="btn-home">← Back to Users</a>
        </div>
        
        <h1>Edit User</h1>
        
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
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label>Account Type</label>
            <select name="account_type" required>
                <option value="admin" <?php echo $user['account_type'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="admin-staff" <?php echo $user['account_type'] === 'admin-staff' ? 'selected' : ''; ?>>Admin Staff</option>
                <option value="teacher" <?php echo $user['account_type'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                <option value="student" <?php echo $user['account_type'] === 'student' ? 'selected' : ''; ?>>Student</option>
            </select>

            <div class="form-actions">
                <button type="submit" class="btn btn-submit">Save</button>
                <a href="./users_list.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
