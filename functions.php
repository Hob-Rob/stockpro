<?php
function checkAuth() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}

function getSalesToday($conn) {
    $result = $conn->query("SELECT SUM(total) as total FROM orders WHERE DATE(created_at)=CURDATE()");
    return $result->fetch_assoc()['total'] ?? 0;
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
?>