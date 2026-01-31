<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* DELETE PRODUCT */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: product.php");
    exit();
}

/* FETCH PRODUCT FOR EDIT */
$editProduct = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editProduct = $stmt->get_result()->fetch_assoc();
}

/* ADD OR UPDATE PRODUCT */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // UPDATE
        $sql = "UPDATE products SET product_name=?, category=?, expiration_date=?, quantity=?, price=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssidi",
            $_POST['product_name'],
            $_POST['category'],
            $_POST['expiration_date'],
            $_POST['quantity'],
            $_POST['price'],
            $_POST['id']
        );
    } else {
        // INSERT
        $sql = "INSERT INTO products (product_name, category, expiration_date, quantity, price)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssdi",
            $_POST['product_name'],
            $_POST['category'],
            $_POST['expiration_date'],
            $_POST['price'],
            $_POST['quantity']
        );
    }
    $stmt->execute();
    header("Location: product.php");
    exit();
}

/* FETCH PRODUCTS */
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
    <style>
       /* Quick button fixes */
.form-actions button {
    padding: 5px 15px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.form-actions button:hover {
    background-color: #0056b3;
}

.product-list table {
    width: 100%;
    border-collapse: collapse;
}

.product-list th, .product-list td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center; /* Optional: centers content */
}

/* Edit/Delete buttons */
.edit-btn, .delete-btn {
    padding: 3px 5px;
    margin: 0 5px; /* Proper spacing between buttons */
    color: white;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
}

/* Colors */
.edit-btn {
    background-color: #28a745; /* Green for Edit */
}

.edit-btn:hover {
    background-color: #218838;
}

.delete-btn {
    background-color: #dc3545; /* Red for Delete */
}

.delete-btn:hover {
    background-color: #c82333;
}

    </style>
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
			<li class="nav-item"><a href="dashboard.php">Dashboard</a></li>
        </ul>

        <a href="logout.php" class="logout-button">Log out</a>
    </nav>

    <main class="main-content">
        <div class="product-page-content">
            <div class="product-form">
                <h2><?= $editProduct ? "Edit Product" : "Add Product" ?></h2>
                <form method="POST" id="productForm">
                    <input type="hidden" name="id" value="<?= $editProduct['id'] ?? '' ?>">
                    <div class="form-group">
                        <label for="product_name">Product Name:</label>
                        <input type="text" id="product_name" name="product_name" value="<?= $editProduct['product_name'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category:</label>
                        <select id="category" name="category" required>
                            <option value="Medicine" <?= ($editProduct['category'] ?? '') == 'Medicine' ? 'selected' : '' ?>>Medicine</option>
                            <option value="Medical Equipment" <?= ($editProduct['category'] ?? '') == 'Medical Equipment' ? 'selected' : '' ?>>Medical Equipment</option>
                            <option value="Skin Care" <?= ($editProduct['category'] ?? '') == 'Skin Care' ? 'selected' : '' ?>>Skin Care</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="expiration_date">Expiration Date:</label>
                        <input type="date" id="expiration_date" name="expiration_date" value="<?= $editProduct['expiration_date'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="<?= $editProduct['quantity'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (₱):</label>
                        <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= $editProduct['price'] ?? '' ?>" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit"><?= $editProduct ? "Update" : "Add Item" ?></button>
                    </div>
                </form>
            </div>

            <div class="product-list">
                <table id="productTable">
				
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Expiration</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                    <?php while ($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= htmlspecialchars($row['expiration_date']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td>₱<?= number_format($row['price'], 2) ?></td>
                        <td>
                            <a href="product.php?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                            <a href="product.php?delete=<?= $row['id'] ?>" class="delete-btn"
                               onclick="return confirm('Delete this product?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
