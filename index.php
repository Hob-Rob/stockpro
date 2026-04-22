<?php
session_start();
// final clean version (no markers!)

// DB CONNECTION
$conn = new mysqli("127.0.0.1", "root", "root", "stockpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------- FUNCTIONS ----------
function checkAuth() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}

function getProducts($conn) {
    return $conn->query("SELECT * FROM products");
}

function getSalesToday($conn) {
    $result = $conn->query("SELECT SUM(total) as total FROM orders WHERE DATE(created_at)=CURDATE()");
    return $result->fetch_assoc()['total'] ?? 0;
}

function getLowStock($conn) {
    return $conn->query("SELECT * FROM products WHERE stock < 5");
}

function getSalesData($conn) {
    $result = $conn->query("
        SELECT DATE(created_at) as date, SUM(total) as total 
        FROM orders 
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");

    $dates = [];
    $totals = [];

    while ($row = $result->fetch_assoc()) {
        $dates[] = $row['date'];
        $totals[] = $row['total'];
    }

    return [$dates, $totals];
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
    $result = $conn->query("SELECT SUM(total) as total FROM orders");
    return $result->fetch_assoc()['total'] ?? 0;
}

function getTotalOrders($conn) {
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    return $result->fetch_assoc()['count'] ?? 0;
}

// ---------- ADD TO CART ----------
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}

// ---------- CHECKOUT ----------
if (isset($_POST['checkout'])) {

    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }

    $total = 0;

    // Calculate total first
    foreach ($_SESSION['cart'] as $id => $qty) {
        $result = $conn->query("SELECT * FROM products WHERE id=$id");
        $product = $result->fetch_assoc();
        $total += $product['price'] * $qty;
    }

    // Insert order
    $conn->query("INSERT INTO orders (user_id, total) VALUES (" . $_SESSION['user'] . ", $total)");
    $order_id = $conn->insert_id;

    // Insert order items
    foreach ($_SESSION['cart'] as $id => $qty) {
        $result = $conn->query("SELECT * FROM products WHERE id=$id");
        $product = $result->fetch_assoc();

        $price = $product['price'];

        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $id, $qty, $price);
        $stmt->execute();

        // Reduce stock
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$id");
    }

    $_SESSION['cart'] = [];

    $success = "Order placed successfully!";
}

// ---------- PAGE ROUTING ----------

require 'config.php';
require 'functions.php';


$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html>
<head>
    <title>StockPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">StockPro</span>

        <div>
            <a class="btn btn-outline-light me-2" href="?page=dashboard">Dashboard</a>
            <a class="btn btn-outline-light me-2" href="?page=products">Products</a>
            <a class="btn btn-outline-light me-2" href="?page=cart">Cart</a>
            <a class="btn btn-outline-light me-2" href="?page=orders">Orders</a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a class="btn btn-warning me-2" href="admin.php">Admin</a>
        <?php endif; ?>

            <?php if (isset($_SESSION['user'])): ?>
                <a class="btn btn-danger" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-success" href="login.php">Login</a>
            <?php endif; ?>
        
        </div>
    </div>
</nav>

<div class="container mt-4">

<!-- SUCCESS MESSAGE -->
<?php if ($page == 'dashboard'): ?>
    <?php checkAuth(); ?>

    <?php if ($_SESSION['role'] === 'admin'): ?>

        <!-- ADMIN DASHBOARD -->
       <?php if ($_SESSION['role'] === 'admin'): ?>

    <div class="card p-3 mb-3 shadow-sm">
        <h4>Today's Sales</h4>
        <h2>£<?php echo getSalesToday($conn); ?></h2>
    </div>

    <!-- ✅ ADD CHART HERE -->
    <?php list($dates, $totals) = getSalesData($conn); ?>

    <div class="card p-3 mb-3 shadow-sm">
        <h4>Sales Overview</h4>
        <canvas id="salesChart"></canvas>
    </div>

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

    <?php endif; ?>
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




        <!-- USER DASHBOARD -->
        <div class="card p-4 shadow-sm text-center">
            <h3>Welcome to StockPro</h3>
            <p>You can browse products, add items to your cart, and view your orders.</p>

            <a href="?page=products" class="btn btn-primary mt-2">Browse Products</a>
        </div>

    <?php endif; ?>

<?php endif; ?>
<!-- PRODUCTS -->
<?php if ($page == 'products'): ?>
    <form method="GET" class="row mb-4">

    <input type="hidden" name="page" value="products">

    <div class="col-md-4">
        <input 
            type="text" 
            name="search" 
            class="form-control" 
            placeholder="Search products..."
            value="<?php echo $_GET['search'] ?? ''; ?>"
        >
    </div>

    <div class="col-md-3">
        <select name="category" class="form-control">
            <option value="">All Categories</option>

            <?php
            $cats = $conn->query("SELECT DISTINCT category FROM products");
            while ($c = $cats->fetch_assoc()):
            ?>
                <option value="<?php echo $c['category']; ?>"
                    <?php if (($_GET['category'] ?? '') == $c['category']) echo 'selected'; ?>>
                    <?php echo $c['category']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

    <div class="row">
            <!-- 🔍 SEARCH FORM HERE -->
        <?php $where = [];

if (!empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $where[] = "name LIKE '%$search%'";
}

if (!empty($_GET['category'])) {
    $category = $conn->real_escape_string($_GET['category']);
    $where[] = "category = '$category'";
}

$sql = "SELECT * FROM products";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$products = $conn->query($sql); ?>

        <?php while ($p = $products->fetch_assoc()): ?>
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

                    <form method="POST" action="?page=products">
                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                        <button class="btn btn-primary" name="add_to_cart">Add to Cart</button>
                    </form>

                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<!-- CART -->
<?php if ($page == 'cart'): ?>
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

        <form method="POST" action="?page=cart">
            <button class="btn btn-success mt-2" name="checkout">Checkout</button>
        </form>

    <?php endif; ?>
<?php endif; ?>

<?php if ($page == 'orders'): ?>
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
             
        <!-- ITEMS INSIDE SAME CELL -->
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

<ul>
<?php while ($item = $items->fetch_assoc()): ?>
    <li>
        <?php echo $item['name']; ?> 
        (x<?php echo $item['quantity']; ?>) 
        - £<?php echo $item['price']; ?>
    </li>
<?php endwhile; ?>
</ul>
            </tbody>
        </table>

    <?php endif; ?>

<?php endif; ?>

<?php if ($page == 'order_details'): ?>
    <?php checkAuth(); ?>

    <?php
    $order_id = $_GET['id'];

    // Get order
    $order = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();

    // SECURITY: normal users can only view their own orders
    if ($_SESSION['role'] !== 'admin' && $order['user_id'] != $_SESSION['user']) {
        die("Access denied");
    }

    // Get items
    $items = $conn->query("
        SELECT oi.quantity, oi.price, p.name 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = $order_id
    ");
    ?>

  <h3>Order #<?php echo $order['id']; ?></h3>

<div class="card p-3 mb-3 shadow-sm">
    <p><strong>Date:</strong> <?php echo $order['created_at']; ?></p>
    <p><strong>Total:</strong> £<?php echo number_format($order['total'], 2); ?></p>
</div>

<!-- ✅ BUTTON HERE -->
<a href="invoice.php?id=<?php echo $order['id']; ?>" class="btn btn-success mb-3">
    Download Invoice
</a>
    
    <h4>Items</h4>

    <div class="card p-3 shadow-sm">
        <ul class="list-group">
            <?php while ($item = $items->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)
                    <span>£<?php echo number_format($item['price'], 2); ?></span>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
   
    <a href="?page=orders" class="btn btn-secondary mt-3">Back to Orders</a>

<?php endif; ?>



</div>




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart');

if (ctx) {
    const labels = <?php echo isset($dates) ? json_encode($dates) : '[]'; ?>;
    const data = <?php echo isset($totals) ? json_encode($totals) : '[]'; ?>;

    if (labels.length > 0) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales (£)',
                    data: data,
                    borderWidth: 2,
                    tension: 0.3
                }]
            }
        });
    }
}
</script>


<?php include 'navbar.php'; ?>

<div class="container mt-4">

<?php
switch ($page) {

    case 'products':
        include 'pages/products.php';
        break;

    case 'cart':
        include 'pages/cart.php';
        break;

    case 'orders':
        include 'pages/orders.php';
        break;

    case 'order_details':
        include 'pages/order_details.php';
        break;

    case 'admin':
        include 'pages/admin.php';
        break;

    default:
        include 'pages/dashboard.php';
        break;
}
?>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>