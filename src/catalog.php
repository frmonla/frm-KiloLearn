<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get filter parameters
$category_id = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($category_id) {
    $query .= " AND p.category_id = ?";
    $params[] = $category_id;
}

if ($search) {
    $query .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = getDB()->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$categories = getDB()->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .filters { margin-bottom: 20px; }
        .product { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .product h3 { margin-top: 0; }
        .stock { color: #28a745; font-weight: bold; }
        .low-stock { color: #dc3545; }
        input, select { padding: 8px; margin-right: 10px; }
        button { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <h1>Catálogo de Productos</h1>
    <a href="index.php">← Volver al Dashboard</a>

    <div class="filters">
        <form method="GET">
            <input type="text" name="search" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="category">
                <option value="">Todas las categorías</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo $category_id == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filtrar</button>
        </form>
    </div>

    <div class="products">
        <?php foreach ($products as $product): ?>
            <div class="product">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
                <p><strong>Categoría:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
                <p><strong>Precio:</strong> $<?php echo number_format($product['price'], 2); ?></p>
                <p class="stock <?php echo $product['stock_quantity'] < 10 ? 'low-stock' : ''; ?>">
                    <strong>Stock:</strong> <?php echo $product['stock_quantity']; ?> unidades
                    <?php if ($product['stock_quantity'] < 10): ?> (Bajo stock)<?php endif; ?>
                </p>
                <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($product['location']); ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
            <p>No se encontraron productos.</p>
        <?php endif; ?>
    </div>
</body>
</html>