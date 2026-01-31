<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* Dashboard Queries */
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalStock = $conn->query("SELECT SUM(quantity) AS total FROM products")->fetch_assoc()['total'];
$outOfStock = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity = 0")->fetch_assoc()['total'];
$totalValue = $conn->query("SELECT SUM(quantity * price) AS total FROM products")->fetch_assoc()['total'];

/* Chart Data */
$categoryData = $conn->query("
    SELECT category, SUM(quantity) AS total_qty
    FROM products
    GROUP BY category
");

$valueData = $conn->query("
    SELECT category, SUM(quantity * price) AS total_value
    FROM products
    GROUP BY category
");

$categories = [];
$quantities = [];
$values = [];

while ($row = $categoryData->fetch_assoc()) {
    $categories[] = $row['category'];
    $quantities[] = $row['total_qty'];
}

while ($row = $valueData->fetch_assoc()) {
    $values[] = $row['total_value'];
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboardstyle.css">
</head>
<body>

<div class="dashboard-container">
    <nav class="sidebar">
        <div class="sidebar-logo">
            <img src="medvaluelogo.jpeg" class="sidebar-logo-icon">
        </div>

        <ul>
            <li class="nav-item"><a href="home.php">Home</a></li>
            <li class="nav-item"><a href="product.php">Product</a></li>
			<li class="nav-item active"><a href="dashboard.php">Dashboard</a></li>
        </ul>

        <a href="logout.php" class="logout-button">Log out</a>
    </nav>

    <main class="main-content">

        <section class="overview-grid">
            <h2>Overview</h2>

            <div class="card">
                <div class="card-info">
                    <div class="number"><?= $totalProducts ?></div>
                    <div class="text">Total Products</div>
                </div>
            </div>

            <div class="card">
                <div class="card-info">
                    <div class="number"><?= $totalStock ?? 0 ?></div>
                    <div class="text">Total Stock</div>
                </div>
            </div>

            <div class="card">
                <div class="card-info">
                    <div class="number"><?= $outOfStock ?></div>
                    <div class="text">Out of Stock</div>
                </div>
            </div>

            <div class="card">
                <div class="card-info">
                    <div class="number">₱<?= number_format($totalValue ?? 0, 2) ?></div>
                    <div class="text">Inventory Value</div>
                </div>
            </div>
        </section>
<section class="chart-section">
    <div class="chart-card">
        <h3>Stock per Category</h3>
        <canvas id="stockChart"></canvas>
    </div>

    <div class="chart-card-value">
        <h3>Inventory Value per Category</h3>
        <canvas id="valueChart"></canvas>
    </div>
</section>

    </main>
</div>
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
		<script>
const categories = <?= json_encode($categories) ?>;
const quantities = <?= json_encode($quantities) ?>;
const values = <?= json_encode($values) ?>;

// Bar Chart — Stock
new Chart(document.getElementById('stockChart'), {
    type: 'bar',
    data: {
        labels: categories,
        datasets: [{
            label: 'Total Stock',
            data: quantities,
        }]
    }
});

// Pie Chart — Value
new Chart(document.getElementById('valueChart'), {
    type: 'pie',
    data: {
        labels: categories,
        datasets: [{
            data: values,
        }]
    }
});
</script>


</body>
</html>
