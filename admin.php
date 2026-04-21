<?php
session_start();

$conn = new mysqli("127.0.0.1", "root", "root", "stockpro");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

// ADD PRODUCT
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $name, $category, $price, $stock);
    $stmt->execute();
}

// DELETE
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM products WHERE id=" . $_GET['delete']);
}

$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <h2 class="mb-4">Admin Panel</h2>

    <div class="card p-3 mb-4 shadow-sm">
        <h4>Add Product</h4>
        <form method="POST" class="row g-2">
            <div class="col-md-3">
                <input class="form-control" name="name" placeholder="Name" required>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="category" placeholder="Category" required>
            </div>
            <div class="col-md-2">
                <input class="form-control" type="number" step="0.01" name="price" placeholder="Price" required>
            </div>
            <div class="col-md-2">
                <input class="form-control" type="number" name="stock" placeholder="Stock" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100" name="add_product">Add</button>
            </div>
        </form>
    </div>

    <div class="row">
        <?php while ($p = $products->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card shadow-sm mb-3 p-3 text-center">

                    <h5><?php echo $p['name']; ?></h5>

                    <?php if (!empty($p['image'])): ?>
                        <img src="<?php echo $p['image']; ?>" class="img-fluid mb-2" style="height:150px; object-fit:contain;">
                    <?php endif; ?>

                    <p>£<?php echo $p['price']; ?></p>
                    <p>Stock: <?php echo $p['stock']; ?></p>

                    <div class="d-flex justify-content-between">
                        <a class="btn btn-warning btn-sm" href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
                        <a class="btn btn-danger btn-sm" href="admin.php?delete=<?php echo $p['id']; ?>">Delete</a>
                    </div>

                </div>
            </div>
        <?php endwhile; ?>
    </div>

</div>

</body>
</html>