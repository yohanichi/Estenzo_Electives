<?php
/**
 * Program Delete Page
 */
require __DIR__ . '/../../config/config.php';

use App\Core\Auth;
use App\Models\Program;
use App\Helpers\Validator;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireLogin();

$programId = $_GET['id'] ?? null;

if ($programId && Validator::positiveInteger($programId)) {
    if (Program::delete((int)$programId)) {
        Redirect::withSuccess('./program_list.php', 'Program deleted successfully!');
    } else {
        Redirect::withError('./program_list.php', 'Error deleting program!');
    }
} else {
    Redirect::withError('./program_list.php', 'Invalid program ID!');
}
?>
