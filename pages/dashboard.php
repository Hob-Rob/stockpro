<?php checkAuth(); ?>

<?php
list($dates, $totals) = getSalesData($conn);
?>

<?php if ($_SESSION['role'] === 'admin'): ?>

<?php
function getLowStock($conn) {
    return $conn->query("SELECT * FROM products WHERE stock < 5");
}

function getTopProducts($conn) {
    return $conn->query("
        SELECT p.name, SUM(oi.quantity * oi.price) as total_sales
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        GROUP BY p.name
        ORDER BY total_sales DESC
        LIMIT 5
    ");
}

function getTotalRevenue($conn) {
    return $conn->query("SELECT SUM(total) as total FROM orders")->fetch_assoc()['total'] ?? 0;
}

function getTotalOrders($conn) {
    return $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'] ?? 0;
}
?>

<div class="card p-3 mb-3 shadow-sm">
    <h4>Today's Sales</h4>
    <h2>£<?php echo getSalesToday($conn); ?></h2>
</div>

<?php if (empty($dates)): ?>
    <p class="text-muted">No sales yet</p>
<?php else: ?>
    <canvas id="salesChart" height="100"></canvas>
<?php endif; ?>

<div class="row mb-4">

    <div class="col-md-4">
        <div class="card p-3 shadow-sm text-center">
            <h5>Total Revenue</h5>
            <h3>£<?php echo getTotalRevenue($conn); ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 shadow-sm text-center">
            <h5>Total Orders</h5>
            <h3><?php echo getTotalOrders($conn); ?></h3>
        </div>
    </div>

</div>

<h4>Top Performing Products</h4>

<div class="card p-3 mb-3 shadow-sm">
<?php $top = getTopProducts($conn); ?>

<?php if ($top->num_rows == 0): ?>
    <p>No data yet</p>
<?php else: ?>
    <ul class="list-group">
        <?php while ($t = $top->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between">
                <?php echo $t['name']; ?>
                <span>£<?php echo number_format($t['total_sales'], 2); ?></span>
            </li>
        <?php endwhile; ?>
    </ul>
<?php endif; ?>
</div>

<h4>Low Stock</h4>

<div class="row">
<?php $low = getLowStock($conn); ?>
<?php while ($p = $low->fetch_assoc()): ?>
    <div class="col-md-4">
        <div class="card p-3 mb-3 shadow-sm">
            <strong><?php echo $p['name']; ?></strong>
            <span class="text-danger">Only <?php echo $p['stock']; ?> left</span>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php else: ?>

<div class="card p-4 shadow-sm text-center">
    <h3>Welcome to StockPro</h3>
    <p>You can browse products, add items to your cart, and view your orders.</p>
    <a href="?page=products" class="btn btn-primary mt-2">Browse Products</a>
</div>

<?php endif; ?>

<?php if (!empty($dates)): ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const canvas = document.getElementById('salesChart');

if (canvas) {
    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: 'Sales (£)',
                data: <?php echo json_encode($totals); ?>,
                borderWidth: 2,
                tension: 0.3
            }]
        }
    });
}
</script>

<?php endif; ?>