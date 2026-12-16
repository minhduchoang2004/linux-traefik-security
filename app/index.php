<?php
$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $products = $pdo->query("SELECT id, name, price FROM products")->fetchAll(PDO::FETCH_ASSOC);
    $status = "Connected";
    $success = true;
} catch (PDOException $e) {
    error_log("Database connection failed");
    http_response_code(503);
    $products = [];
    $status = "Unavailable";
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Group 3 Traefik Lab</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; padding: 35px; color: #1e293b; }
        .container { max-width: 850px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #1e293b; color: white; }
        .status { padding: 12px; background: #e2e8f0; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Linux System with Traefik</h1>
        <p>Group 3 - Web Application</p>
        <p class="status">Database Status: <?= htmlspecialchars($status) ?></p>
        <h2>Product List</h2>
        <?php if ($success): ?>
            <table>
                <tr><th>ID</th><th>Product Name</th><th>Price (VND)</th></tr>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= (int) $product['id'] ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= number_format($product['price']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Service temporarily unavailable.</p>
        <?php endif; ?>
    </div>
</body>
</html>
