<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">StockPro</span>

        <div>
            <a class="btn btn-outline-light me-2" href="?page=dashboard">Dashboard</a>
            <a class="btn btn-outline-light me-2" href="?page=products">Products</a>
            <a class="btn btn-outline-light me-2" href="?page=cart">Cart</a>
            <a class="btn btn-outline-light me-2" href="?page=orders">Orders</a>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a class="btn btn-warning me-2" href="?page=admin">Admin</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['user'])): ?>
                <a class="btn btn-danger" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-success" href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>