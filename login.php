<?php
session_start();

$conn = new mysqli("127.0.0.1", "root", "root", "stockpro");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php?page=dashboard");
            exit();
        }
    }

    $error = "Invalid login";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - StockPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center" style="height:100vh;">

<div class="card p-4 shadow" style="width:350px;">
    <h3 class="text-center mb-3">StockPro Login</h3>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-primary w-100" name="login">Login</button>
    </form>
</div>

</body>
</html>