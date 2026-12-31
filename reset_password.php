
<?php
require_once("includes/security.php");
require_once("includes/db.php");

$message = "";
$token = $_GET["token"] ?? "";

if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
    $token = "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    validate_csrf_token();

    $token = $_POST["token"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        $message = "Invalid reset link.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } else {
        $tokenHash = hash("sha256", $token);

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, user_id FROM password_resets
             WHERE token_hash = ?
             AND expires_at > NOW()
             AND used_at IS NULL"
        );

        mysqli_stmt_bind_param($stmt, "s", $tokenHash);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($reset = mysqli_fetch_assoc($result)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            mysqli_begin_transaction($conn);

            try {
                $update = mysqli_prepare(
                    $conn,
                    "UPDATE users SET password = ? WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $update,
                    "si",
                    $newHash,
                    $reset["user_id"]
                );

                mysqli_stmt_execute($update);

                $markUsed = mysqli_prepare(
                    $conn,
                    "UPDATE password_resets SET used_at = NOW()
                     WHERE id = ? AND used_at IS NULL"
                );

                mysqli_stmt_bind_param(
                    $markUsed,
                    "i",
                    $reset["id"]
                );

                mysqli_stmt_execute($markUsed);

                if (mysqli_stmt_affected_rows($markUsed) !== 1) {
                    throw new Exception("Token already used.");
                }

                mysqli_commit($conn);

                $message = "Password reset successful! You can now log in.";
                $token = "";

            } catch (Throwable $e) {
                mysqli_rollback($conn);
                $message = "Password reset failed. Please try again.";
            }
        } else {
            $message = "This reset link is invalid, expired, or already used.";
            $token = "";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - HabitNest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1>Reset Your Password</h1>

    <p style="color:#367545;">
        <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
    </p>

    <?php if ($token !== ""): ?>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
               value="<?php echo generate_csrf_token(); ?>">

        <input type="hidden" name="token"
               value="<?php echo htmlspecialchars($token, ENT_QUOTES, "UTF-8"); ?>">

        <label>New Password</label>
        <input type="password" name="password"
               minlength="8" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password"
               minlength="8" required>

        <input type="submit" value="Reset Password">

    </form>

    <?php endif; ?>

    <p style="margin-top:15px;">
        <a href="login.php">Back to Login</a>
    </p>

</div>

</body>
</html>
