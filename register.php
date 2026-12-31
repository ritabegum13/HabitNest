
<?php
require_once("includes/security.php");
require_once("includes/db.php");

if(isset($_POST['register']))
{
    // CSRF protection
    validate_csrf_token();

    // Collect form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check whether email already exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");

    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);

    $result = mysqli_stmt_get_result($check);

    if(mysqli_num_rows($result) > 0)
    {
        echo "<script>alert('Email already exists!');</script>";
    }
    else
    {
        // Insert new user securely
        $sql = mysqli_prepare(
            $conn,
            "INSERT INTO users(name, email, password) VALUES(?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $sql,
            "sss",
            $name,
            $email,
            $hashed_password
        );

        if(mysqli_stmt_execute($sql))
        {
            echo "<script>
                    alert('Registration Successful!');
                    window.location.href='login.php';
                  </script>";
            exit();
        }
        else
        {
            echo "Registration failed. Please try again.";
        }

        mysqli_stmt_close($sql);
    }

    mysqli_stmt_close($check);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - HabitNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Create Account</h2>

<form method="POST">

<input type="hidden" name="csrf_token"
       value="<?php echo generate_csrf_token(); ?>">

Name:<br>
<input type="text" name="name" required><br><br>

Email:<br>
<input type="email" name="email" required><br><br>

Password:<br>
<input type="password" name="password" required><br><br>

<input type="submit" name="register" value="Register">

</form>

</body>
</html>
