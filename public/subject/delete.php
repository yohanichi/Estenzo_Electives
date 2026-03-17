<?php
/**
 * Subject Delete Page
 */
require __DIR__ . '/../../config/config.php';

use App\Core\Auth;
use App\Models\Subject;
use App\Helpers\Validator;
use App\Helpers\Redirect;

$auth = new Auth();
$auth->requireLogin();

$subjectId = $_GET['id'] ?? null;

if ($subjectId && Validator::positiveInteger($subjectId)) {
    if (Subject::delete((int)$subjectId)) {
        Redirect::withSuccess('./subject_list.php', 'Subject deleted successfully!');
    } else {
        Redirect::withError('./subject_list.php', 'Error deleting subject!');
    }
} else {
    Redirect::withError('./subject_list.php', 'Invalid subject ID!');
}
?>
