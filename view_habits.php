
<?php
require_once("includes/security.php");
require_once("includes/db.php");

// Check user login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Search and filter values
$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

// Allow only valid status values
if(!in_array($status, ['', 'Pending', 'Completed'], true)){
    $status = '';
}

// Prepare search pattern
$search_pattern = "%" . $search . "%";

// Secure SQL query
$sql = "SELECT * FROM habits
        WHERE user_id = ?
        AND (? = '' OR habit_name LIKE ?)
        AND (? = '' OR status = ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "issss",
    $user_id,
    $search,
    $search_pattern,
    $status,
    $status
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Habits - HabitNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include("includes/navbar.php"); ?>

<div class="container">
<h1>🌿 HabitNest</h1>

<h2>📋 My Habits</h2>

<form method="GET">

<input type="text"
name="search"
placeholder="🔍 Search Habit"
value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

<select name="status">

<option value="">All</option>

<option value="Pending"
<?php if($status == "Pending") echo "selected"; ?>>
Pending
</option>

<option value="Completed"
<?php if($status == "Completed") echo "selected"; ?>>
Completed
</option>

</select>

<input type="submit" value="Search">

</form>

<br>

<table>

<tr>
    <th>ID</th>
    <th>Habit</th>
    <th>Description</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo (int) $row['id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['habit_name'], ENT_QUOTES, 'UTF-8'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
</td>

<td>
<?php
if($row['status'] == "Completed")
{
    echo "✅ Completed";
}
else
{
    echo "⏳ Pending";
}
?>
</td>

<td>
<?php echo htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8'); ?>
</td>

<td>

<a href="edit_habit.php?id=<?php echo (int) $row['id']; ?>">✏️ Edit</a>
|

<form method="POST" action="delete_habit.php" style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this habit?');">

    <input type="hidden" name="csrf_token"
           value="<?php echo generate_csrf_token(); ?>">

    <input type="hidden" name="id"
           value="<?php echo (int) $row['id']; ?>">

    <button type="submit" name="delete">🗑️ Delete</button>

</form>

|

<?php
if($row['status'] == "Pending")
{
?>

<form method="POST" action="update_status.php" style="display:inline;">

    <input type="hidden" name="csrf_token"
           value="<?php echo generate_csrf_token(); ?>">

    <input type="hidden" name="id"
           value="<?php echo (int) $row['id']; ?>">

    <button type="submit" name="complete">✅ Complete</button>

</form>

<?php
}
else
{
    echo "✔ Done";
}
?>

</td>

</tr>

<?php
}
?>

</table>

<?php
mysqli_stmt_close($stmt);
?>

<br><br>

<p style="text-align:center;">
<a href="dashboard.php">🏠 Back to Dashboard</a>
</p>

</div>

<?php include("includes/footer.php"); ?>

</body>
</html>
