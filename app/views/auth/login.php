<?php
// Ensure session is started only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Page metadata -->
    <meta charset="UTF-8">
    <title>System Login</title>

    <!-- Main application stylesheet -->
    <link rel="stylesheet" href="/student_management/assets/css/style.css">

    <!-- Google Font for modern UI typography -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body class="auth-page">

<!-- Display flash messages  -->
<?php include __DIR__ . "/../../../includes/flash_message.php"; ?>

<div class="container login-card">

    <!-- Page heading -->
    <h2>System Login</h2>

    <!-- Login form -->
    <!-- Submits to front controller with 'login' route -->
    <form method="POST"
          action="/student_management/public/index.php?page=login">

        <!-- Username input -->
        <div class="form-group">
            <input type="text"
                   name="username"
                   placeholder="Username"
                   required>
        </div>

        <!-- Password input -->
        <div class="form-group">
            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>
        </div>

        <!-- Submit button -->
        <button type="submit" class="btn btn-primary btn-full">
            Login
        </button>

    </form>

    <!-- Footer navigation -->
    <div style="text-align:center; margin-top:20px;">
        <a href="/student_management/public/index.php?page=about"
           style="color:#9b7bff; font-size:14px;">
            About System
        </a>
    </div>

</div>

</body>
</html>
