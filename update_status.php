
<?php
require_once("includes/security.php");
require_once("includes/db.php");

// Check user login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Allow POST requests only
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: view_habits.php");
    exit();
}

// Validate CSRF token
validate_csrf_token();

// Get logged-in user ID
$user_id = (int) $_SESSION['user_id'];

// Validate habit ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if(!$id || $id <= 0){
    header("Location: view_habits.php");
    exit();
}

// Update only the logged-in user's pending habit
$sql = mysqli_prepare(
    $conn,
    "UPDATE habits
     SET status = 'Completed'
     WHERE id = ? AND user_id = ? AND status = 'Pending'"
);

mysqli_stmt_bind_param($sql, "ii", $id, $user_id);

mysqli_stmt_execute($sql);

mysqli_stmt_close($sql);

// Return to My Habits
header("Location: view_habits.php");
exit();
?>
