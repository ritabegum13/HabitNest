
<?php
require_once("includes/security.php");
require_once("includes/db.php");

// Check user login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Get habit ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if(!$id || $id <= 0){
    header("Location: view_habits.php");
    exit();
}

// Fetch only the logged-in user's habit
$sql = mysqli_prepare(
    $conn,
    "SELECT habit_name, description
     FROM habits
     WHERE id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($sql, "ii", $id, $user_id);
mysqli_stmt_execute($sql);

$result = mysqli_stmt_get_result($sql);
$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($sql);

// Check whether habit exists
if(!$row){
    header("Location: view_habits.php");
    exit();
}

$error = "";

if(isset($_POST['update'])){

    // Validate CSRF token
    validate_csrf_token();

    $habit_name = trim($_POST['habit_name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if($habit_name === ""){
        $error = "Habit name is required!";
    }
    else{

        // Secure habit update
        $update = mysqli_prepare(
            $conn,
            "UPDATE habits
             SET habit_name = ?, description = ?
             WHERE id = ? AND user_id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssii",
            $habit_name,
            $description,
            $id,
            $user_id
        );

        if(mysqli_stmt_execute($update)){
            mysqli_stmt_close($update);

            header("Location: view_habits.php");
            exit();
        }
        else{
            $error = "Unable to update habit. Please try again.";
            mysqli_stmt_close($update);
        }
    }

    // Keep submitted values in the form
    $row['habit_name'] = $habit_name;
    $row['description'] = $description;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Habit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container">

<h2>Edit Habit</h2>

<?php
if($error != ""){
    echo "<p style='color:red;'>" .
         htmlspecialchars($error, ENT_QUOTES, 'UTF-8') .
         "</p>";
}
?>

<form method="POST">

<input type="hidden" name="csrf_token"
       value="<?php echo generate_csrf_token(); ?>">

Habit Name:<br>

<input type="text"
name="habit_name"
value="<?php echo htmlspecialchars($row['habit_name'], ENT_QUOTES, 'UTF-8'); ?>"
required>

<br><br>

Description:<br>

<textarea name="description"><?php
echo htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8');
?></textarea>

<br><br>

<input type="submit" name="update" value="Update Habit">

</form>

<br>

<a href="view_habits.php">Back</a>

</div>

<?php include("includes/footer.php"); ?>

</body>
</html>
