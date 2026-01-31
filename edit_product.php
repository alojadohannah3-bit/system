<?php
include "db.php";
$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        "UPDATE products SET product_name=?, category=?, expiration_date=?, quantity=?, price=? WHERE id=?"
    );
    $stmt->bind_param(
        "sssidi",
        $_POST['product_name'],
        $_POST['category'],
        $_POST['expiration_date'],
        $_POST['quantity'],
        $_POST['price'],
        $id
    );
    $stmt->execute();
    header("Location: product.php");
}

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="product.css">
</head>
<body>

<form method="POST" class="product-form">
    <h2>Edit Product</h2>
    <input type="text" name="product_name" value="<?= $product['product_name'] ?>" required>
    <select name="category">
        <option <?= $product['category']=='Medicine'?'selected':'' ?>>Medicine</option>
        <option <?= $product['category']=='Medical Equipment'?'selected':'' ?>>Medical Equipment</option>
        <option <?= $product['category']=='Skin Care'?'selected':'' ?>>Skin Care</option>
    </select>
    <input type="date" name="expiration_date" value="<?= $product['expiration_date'] ?>">
    <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required>
    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
    <button>Update</button>
</form>

</body>
</html>

