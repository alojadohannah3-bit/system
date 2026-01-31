<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // FIXED CREDENTIALS
    if ($username === "Admin" && $password === "123") {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid login";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="login_style.css">
</head>
<body>

<form method="POST" class="login-container">
    <img src="medvaluelogo.jpeg" class="circle-logo">
    <h2>LOG IN</h2>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <!-- FIXED INPUT NAMES -->
	
            <div class="input-group">
                <label for="username">Username</label>
					<input type="text" name="username" placeholder="Username" required>
    
			<div class="password-wrapper">
				<label for="password">Password</label>
					<input type="password" name="password" id="password" placeholder="Password" required>
				</div>

    <button type="submit" class="login-btn">LOG IN</button>
</form>

<script>
function toggle() {
    const p = document.getElementById("password");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>