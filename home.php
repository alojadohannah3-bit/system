<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
 <nav class="sidebar">
        <div class="sidebar-logo">
            <img src="medvaluelogo.jpeg" class="sidebar-logo-icon">
        </div>

        <ul>
            <li class="nav-item"><a href="home.php">Home</a></li>
            <li class="nav-item"><a href="product.php">Product</a></li>
			<li class="nav-item"><a href="dashboard.php">Dashboard</a></li>
        </ul>

        <a href="logout.php" class="logout-button">Log out</a>
    </nav>


    <main class="main-content">
             
            </header>
            <section class="welcome-section" id="homeContent">
                <h1>Welcome to MedValue Pharmacy</h1>
            </section>
            <section class="about-us-section">
                <h2>About Us</h2>
                <p>MedValue Pharmacy is dedicated to providing quality healthcare products and services to our community. Your health and well-being are our top priorities!</p>
            </section>
    </main>
</div>
</body>
</html>
