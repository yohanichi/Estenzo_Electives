<?php
/**
 * Logout Page
 */
require __DIR__ . '/../config/config.php';

use App\Core\Auth;

$auth = new Auth();
$auth->logout();

header('Location: ./login.php');
exit;
?>
