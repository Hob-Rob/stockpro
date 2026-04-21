<?php
session_start();

$conn = new mysqli("127.0.0.1", "root", "root", "stockpro");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$id = $_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    if ($_FILES['image']['name']) {
        $target = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $target = $product['image'];
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, image=? WHERE id=?");
    $stmt->bind_param("ssdisi", $name, $category, $price, $stock, $target, $id);
    $stmt->execute();

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow" style="max-width:500px; margin:auto;">

        <h3 class="mb-3 text-center">Edit Product</h3>

        <form method="POST" enctype="multipart/form-data">

            <input class="form-control mb-3" name="name" value="<?php echo $product['name']; ?>">

            <input class="form-control mb-3" name="category" value="<?php echo $product['category']; ?>">

            <input class="form-control mb-3" type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>">

            <input class="form-control mb-3" type="number" name="stock" value="<?php echo $product['stock']; ?>">

            <input class="form-control mb-3" type="file" name="image">

            <button class="btn btn-primary w-100" name="update">Update Product</button>

        </form>

    </div>
</div>

</body>
</html>