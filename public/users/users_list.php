<?php
/**
 * Users List Page
 */
require __DIR__ . '/../../config/config.php';

use App\Core\Auth;
use App\Models\User;

$auth = new Auth();
$auth->requireAdmin();

$users = User::findAll();
$success = $_SESSION['success'] ?? null;
if ($success) unset($_SESSION['success']);
$error = $_SESSION['error'] ?? null;
if ($error) unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Users Management</title>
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
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        h1 {
            color: #333;
            font-size: 2em;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .btn-add {
            background: #48bb78;
        }
        
        .btn-add:hover {
            background: #38a169;
        }
        
        .btn-home {
            background: #718096;
            font-size: 0.9em;
            padding: 8px 15px;
        }
        
        .btn-home:hover {
            background: #4a5568;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table thead {
            background-color: #f7fafc;
        }
        
        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        table th {
            font-weight: 600;
            color: #2d3748;
        }
        
        table tr:hover {
            background-color: #f7fafc;
        }
        
        .btn-edit {
            background: #4299e1;
            padding: 8px 15px;
            font-size: 0.9em;
            text-decoration: none;
        }
        
        .btn-edit:hover {
            background: #3182ce;
        }
        
        .btn-delete {
            background: #e53e3e;
            padding: 8px 15px;
            font-size: 0.9em;
            text-decoration: none;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c53030;
        }
        
        .nav-top {
            margin-bottom: 20px;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #48bb78;
        }

        .alert-error {
            background-color: #fed7d7;
            color: #c53030;
            border-left: 4px solid #c53030;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="../home.php" class="btn btn-home">← Back to Home</a>
        </div>
        
        <div class="header">
            <h1>Users Management</h1>
            <a href="./users_new.php" class="btn btn-add">+ Create User</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Account Type</th>
                    <th>Created On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['account_type']); ?></td>
                        <td><?php echo htmlspecialchars($user['created_on']); ?></td>
                        <td>
                            <a href="./users_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="./delete.php?id=<?php echo $user['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
