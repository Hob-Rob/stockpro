<h3>Your Cart</h3>

<?php if (empty($_SESSION['cart'])): ?>
    <p>No items in cart</p>
<?php else: ?>

<ul class="list-group mb-3">
<?php 
$total = 0;

foreach ($_SESSION['cart'] as $id => $qty): 
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $p = $result->fetch_assoc();

    $subtotal = $p['price'] * $qty;
    $total += $subtotal;
?>
    <li class="list-group-item d-flex justify-content-between">
        <?php echo $p['name']; ?> (x<?php echo $qty; ?>)
        <span>£<?php echo number_format($subtotal, 2); ?></span>
    </li>
<?php endforeach; ?>
</ul>

<h4>Total: £<?php echo number_format($total, 2); ?></h4>

<form method="POST">
    <button class="btn btn-success" name="checkout">Checkout</button>
</form>

<?php endif; ?>