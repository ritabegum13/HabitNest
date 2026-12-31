
<?php
require_once("includes/security.php");
require_once("includes/db.php");

// Check user login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){

    // Validate CSRF token
    validate_csrf_token();

    // Get logged-in user ID
    $user_id = (int) $_SESSION['user_id'];

    // Collect form data
    $habit_name = trim($_POST['habit_name']);
    $description = trim($_POST['description']);

    // Validate habit name
    if($habit_name === ""){
        echo "<script>alert('Habit name is required!');</script>";
    }
    else{

        // Insert habit using prepared statement
        $sql = mysqli_prepare(
            $conn,
            "INSERT INTO habits
            (user_id, habit_name, description, status, created_at)
            VALUES (?, ?, ?, 'Pending', CURDATE())"
        );

        mysqli_stmt_bind_param(
            $sql,
            "iss",
            $user_id,
            $habit_name,
            $description
        );

        if(mysqli_stmt_execute($sql)){
            echo "<script>
                    alert('Habit Added Successfully!');
                    window.location.href='view_habits.php';
                  </script>";
            exit();
        }
        else{
            echo "Error adding habit. Please try again.";
        }

        mysqli_stmt_close($sql);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Habit - HabitNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="container">

<h1>🌿 HabitNest</h1>

<h2>➕ Add New Habit</h2>

<form method="POST">

<input type="hidden" name="csrf_token"
       value="<?php echo generate_csrf_token(); ?>">

<label>Habit Name</label>
<input type="text" name="habit_name" placeholder="Enter habit name" required>

<label>Description</label>
<textarea name="description" rows="5" placeholder="Enter a short description"></textarea>

<input type="submit" name="add" value="➕ Add Habit">

</form>

<br>

<p style="text-align:center;">
<a href="dashboard.php">🏠 Back to Dashboard</a>
</p>

</div>

<?php include("includes/footer.php"); ?>

</body>
</html>
