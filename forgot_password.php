
<?php
require_once("includes/security.php");
require_once("includes/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    validate_csrf_token();

    $email = trim($_POST["email"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {
            // Generate a secure random token.
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);

            // Token will expire after 15 minutes.
            $expiresAt = date("Y-m-d H:i:s", time() + 900);

            $insert = mysqli_prepare(
                $conn,
                "INSERT INTO password_resets
                (user_id, token_hash, expires_at)
                VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insert,
                "iss",
                $user["id"],
                $tokenHash,
                $expiresAt
            );

            mysqli_stmt_execute($insert);

            // Development only: show the reset link locally.
            $message = "Reset link: http://localhost/HabitNest/reset_password.php?token=" . urlencode($token);
        } else {
            $message = "If the account exists, a reset link can be generated.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - HabitNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>Forgot Password?</h1>

    <p>Enter your registered email address to request a password reset.</p>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
               value="<?php echo generate_csrf_token(); ?>">

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your registered email"
               required>

        <input type="submit" value="Generate Reset Link">

    </form>

    <p style="margin-top:15px;">
        <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
    </p>

    <a href="login.php">Back to Login</a>

</div>

</body>
</html>
