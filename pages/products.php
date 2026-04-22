<h3>Products</h3>

<div class="row">
<?php
$products = $conn->query("SELECT * FROM products");

while ($p = $products->fetch_assoc()):
$currentInCart = $_SESSION['cart'][$p['id']] ?? 0;
?>

<div class="col-md-4">
    <div class="card shadow-sm mb-4 p-3 text-center">

        <h5><?php echo $p['name']; ?></h5>

        <div style="height:150px; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
            <?php if (!empty($p['image'])): ?>
                <img src="<?php echo $p['image']; ?>" style="max-height:100%; max-width:100%; object-fit:contain;">
            <?php endif; ?>
        </div>

        <p class="mt-2 fw-bold">£<?php echo $p['price']; ?></p>
        <p>Stock: <?php echo $p['stock']; ?></p>

        <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">

            <?php if ($p['stock'] > $currentInCart): ?>
                <button class="btn btn-primary" name="add_to_cart">Add to Cart</button>
            <?php else: ?>
                <button class="btn btn-secondary" disabled>Out of Stock</button>
            <?php endif; ?>
        </form>

    </div>
</div>

<?php endwhile; ?>
</div>