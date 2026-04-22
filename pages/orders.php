<?php checkAuth(); ?>

<h3>Order History</h3>

<?php
if ($_SESSION['role'] === 'admin') {
    $orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
} else {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $_SESSION['user']);
    $stmt->execute();
    $orders = $stmt->get_result();
}
?>

<?php if ($orders->num_rows == 0): ?>
    <p>No orders yet</p>
<?php else: ?>

<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total (£)</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>

<?php while ($o = $orders->fetch_assoc()): ?>

<tr>
    <td>
        <a href="?page=order_details&id=<?php echo $o['id']; ?>">
            #<?php echo $o['id']; ?>
        </a>

        <!-- Order items -->
        <ul class="mt-2 mb-0">
        <?php
        $items = $conn->query("
            SELECT oi.quantity, oi.price, p.name 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = " . $o['id']
        );

        while ($item = $items->fetch_assoc()):
        ?>
            <li>
                <?php echo $item['name']; ?> 
                (x<?php echo $item['quantity']; ?>)
                - £<?php echo number_format($item['price'], 2); ?>
            </li>
        <?php endwhile; ?>
        </ul>

    </td>

    <td>£<?php echo number_format($o['total'], 2); ?></td>
    <td><?php echo $o['created_at']; ?></td>
</tr>

<?php endwhile; ?>

    </tbody>
</table>

<?php endif; ?>