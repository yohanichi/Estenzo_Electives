<?php
/**
 * Program Edit Page
 */
require __DIR__ . '/../../config/config.php';

use App\Core\Auth;
use App\Models\Program;
use App\Helpers\Validator;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireLogin();

$programId = $_GET['id'] ?? null;
$errors = [];
$program = null;
$code = '';
$title = '';
$years = '';

// Load program data
if ($programId && Validator::positiveInteger($programId)) {
    $program = Program::findById((int)$programId);
    if ($program) {
        $code = $program['code'];
        $title = $program['title'];
        $years = $program['years'];
    } else {
        $errors[] = "Program not found.";
    }
} else {
    $errors[] = "Invalid program ID.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $programId) {
    $code = trim($_POST['code'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $years = trim($_POST['years'] ?? '');
    
    // Validation
    if (!Validator::required($code)) {
        $errors[] = "Program code is required.";
    } elseif (Program::existsCode($code, (int)$programId)) {
        $errors[] = "Program code already exists.";
    }
    
    if (!Validator::required($title)) {
        $errors[] = "Program title is required.";
    } elseif (Program::existsTitle($title, (int)$programId)) {
        $errors[] = "Program title already exists.";
    }
    
    if (!Validator::required($years)) {
        $errors[] = "Years is required.";
    } elseif (!Validator::positiveInteger($years)) {
        $errors[] = "Years must be a positive integer.";
    }
    
    // If no errors, update database
    if (empty($errors)) {
        if (Program::update((int)$programId, $code, $title, (int)$years)) {
            Redirect::withSuccess('./program_list.php', 'Program updated successfully!');
        } else {
            $errors[] = "Database error while updating program.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program</title>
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
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 600;
            font-size: 1em;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 1em;
            font-family: inherit;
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
            margin-top: 30px;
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
            background-color: #fed7d7;
            color: #c53030;
            border-left: 4px solid #c53030;
        }
        
        .alert ul {
            margin-left: 20px;
            margin-top: 10px;
        }
        
        .alert li {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="./program_list.php" class="btn-home">← Back to Programs</a>
        </div>
        
        <h1>Edit Program</h1>
        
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
        
        <?php if ($program && $programId): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="code">Program Code:</label>
                    <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($code); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="title">Program Title:</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="years">Years of Program:</label>
                    <input type="number" id="years" name="years" min="1" value="<?php echo htmlspecialchars($years); ?>" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-submit">Update Program</button>
                    <a href="./program_list.php" class="btn btn-cancel">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
