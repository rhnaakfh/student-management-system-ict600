<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>System Login</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body class="auth-page">

<!-- Flash message include -->
<?php include "includes/flash_message.php"; ?>

<div class="container login-card">

    <h2>System Login</h2>

    <form method="POST" action="login_process.php">

        <div class="form-group">
            <input type="text"
                   name="username"
                   placeholder="Username"
                   required>
        </div>

        <div class="form-group">
            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>
        </div>

        <button type="submit" class="btn btn-primary btn-full">
            Login
        </button>

    </form>

    <div style="text-align:center; margin-top:20px;">
        <a href="about.php" style="color:#9b7bff; font-size:14px;">
            Go to About Page
        </a>
    </div>

</div>

</body>
</html>
