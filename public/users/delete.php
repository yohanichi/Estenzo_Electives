<?php
/**
 * Users Delete Page
 */
require __DIR__ . '/../../config/config.php';

use App\Core\Auth;
use App\Models\User;
use App\Helpers\Validator;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireAdmin();

$userId = (int)($_GET['id'] ?? 0);

if ($userId && Validator::positiveInteger($userId)) {
    if (User::delete($userId)) {
        Redirect::withSuccess('./users_list.php', 'User deleted successfully!');
    } else {
        Redirect::withError('./users_list.php', 'Error deleting user!');
    }
} else {
    Redirect::withError('./users_list.php', 'Invalid user ID!');
}
?>
