<?php
require_once __DIR__ . '/../functions.php';

checkAuth();

if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}
?>

<h2>Admin Panel</h2>

<!-- ADD PRODUCT -->
<div class="card p-3 mb-4 shadow-sm">
    <h4>Add Product</h4>

    <form method="POST" enctype="multipart/form-data">
        <input class="form-control mb-2" type="text" name="name" placeholder="Product Name" required>
        <input class="form-control mb-2" type="number" step="0.01" name="price" placeholder="Price" required>
        <input class="form-control mb-2" type="number" name="stock" placeholder="Stock" required>
        <input class="form-control mb-2" type="text" name="category" placeholder="Category">
        <input class="form-control mb-2" type="file" name="image">

        <button class="btn btn-success" name="add_product">Add Product</button>
    </form>
</div>

<?php
// ADD PRODUCT LOGIC
if (isset($_POST['add_product'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];

    $imagePath = "";

    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . "/../uploads/";
        $publicPath = "uploads/" . time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . basename($publicPath));
        $imagePath = $publicPath;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }
    if (!empty($_FILES['image']['name']) && file_exists(__DIR__ . "/../" . $current['image'])) {
    unlink(__DIR__ . "/../" . $current['image']);
}

    $stmt = $conn->prepare("INSERT INTO products (name, price, stock, category, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdiis", $name, $price, $stock, $category, $imagePath);
    $stmt->execute();

    echo "<div class='alert alert-success mt-2'>Product added!</div>";
}
?>

---
<?php
if (isset($_POST['edit_product'])) {

    $id = (int)$_POST['edit_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];

    // Get current image
    $result = $conn->query("SELECT image FROM products WHERE id=$id");
    $current = $result->fetch_assoc();
    $imagePath = $current['image'];

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $imagePath = $targetDir . time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    $stmt = $conn->prepare("
        UPDATE products 
        SET name=?, price=?, stock=?, category=?, image=? 
        WHERE id=?
    ");

    $stmt->bind_param("sdiisi", $name, $price, $stock, $category, $imagePath, $id);
    $stmt->execute();

    echo "<div class='alert alert-success mt-2'>Product updated!</div>";
}
?>


<!-- PRODUCT LIST -->
<h4>Manage Products</h4>

<div class="card p-3 shadow-sm">

<?php
$products = $conn->query("SELECT * FROM products");
?>

<table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

<?php while ($p = $products->fetch_assoc()): ?>

<tr>
    <td><?php echo $p['name']; ?></td>
    <td>£<?php echo $p['price']; ?></td>
    <td class="<?php echo ($p['stock'] < 5) ? 'text-danger fw-bold' : ''; ?>">
    <?php echo $p['stock']; ?>
    </td>

    <td>
        <?php if (!empty($p['image'])): ?>
            <img src="<?php echo $p['image']; ?>" width="50">
        <?php endif; ?>
    </td>

    <td>

<!-- EDIT BUTTON -->
<button class="btn btn-primary btn-sm" onclick="toggleEdit(<?php echo $p['id']; ?>)">
    Edit
</button>

<!-- DELETE -->
<form method="POST" style="display:inline;">
    <input type="hidden" name="delete_id" value="<?php echo $p['id']; ?>">
    <button class="btn btn-danger btn-sm">Delete</button>
</form>

<!-- EDIT FORM -->
<div id="edit-<?php echo $p['id']; ?>" style="display:none; margin-top:10px;">

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?php echo $p['id']; ?>">

        <input class="form-control mb-1" type="text" name="name" value="<?php echo $p['name']; ?>">
        <input class="form-control mb-1" type="number" step="0.01" name="price" value="<?php echo $p['price']; ?>">
        <input class="form-control mb-1" type="number" name="stock" value="<?php echo $p['stock']; ?>">
        <input class="form-control mb-1" type="text" name="category" value="<?php echo $p['category']; ?>">
        <input class="form-control mb-1" type="file" name="image">
        <?php if (!empty($p['image'])): ?>
            <img src="<?php echo $p['image']; ?>" width="60" class="mb-1">
        <?php endif; ?>
        <button class="btn btn-success btn-sm" name="edit_product">Save</button>
    </form>

</div>

</td>
</tr>

<?php endwhile; ?>

    </tbody>
</table>
</div>

<?php
// DELETE PRODUCT
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $conn->query("DELETE FROM products WHERE id=$id");

    echo "<div class='alert alert-warning mt-2'>Product deleted</div>";
}
?>

<script>
function toggleEdit(id) {
    const el = document.getElementById('edit-' + id);
    el.style.display = (el.style.display === 'none') ? 'block' : 'none';
}
</script>