<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get basic inventory stats
$total_products = getDB()->query("SELECT COUNT(*) FROM products")->fetchColumn();
$low_stock_products = getDB()->query("SELECT COUNT(*) FROM products WHERE stock_quantity < 10")->fetchColumn();
$total_categories = getDB()->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Get products by category
$category_stats = getDB()->query("
    SELECT c.name, COUNT(p.id) as product_count, SUM(p.stock_quantity) as total_stock
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id, c.name
")->fetchAll(PDO::FETCH_ASSOC);

// Get recent reports (if any)
$recent_reports = getDB()->query("
    SELECT r.*, u.username
    FROM reports r
    JOIN users u ON r.generated_by = u.id
    ORDER BY r.created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Inventario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .stats { display: flex; gap: 20px; margin: 20px 0; }
        .stat-card { background: #f8f9fa; padding: 15px; border-radius: 5px; flex: 1; text-align: center; }
        .stat-number { font-size: 2em; font-weight: bold; color: #007bff; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f8f9fa; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <h1>Reportes de Inventario</h1>
    <a href="index.php">← Volver al Dashboard</a>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_products; ?></div>
            <div>Total de Productos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $low_stock_products; ?></div>
            <div>Productos con Stock Bajo</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_categories; ?></div>
            <div>Categorías</div>
        </div>
    </div>

    <h2>Productos por Categoría</h2>
    <table>
        <thead>
            <tr>
                <th>Categoría</th>
                <th>Cantidad de Productos</th>
                <th>Stock Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($category_stats as $stat): ?>
                <tr>
                    <td><?php echo htmlspecialchars($stat['name']); ?></td>
                    <td><?php echo $stat['product_count']; ?></td>
                    <td><?php echo $stat['total_stock']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Reportes Recientes</h2>
    <?php if (empty($recent_reports)): ?>
        <p>No hay reportes generados aún.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Generado por</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_reports as $report): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['type']); ?></td>
                        <td><?php echo htmlspecialchars($report['username']); ?></td>
                        <td><?php echo $report['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>