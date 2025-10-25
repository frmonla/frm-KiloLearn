<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_role = $_SESSION['user_role'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Consulta de Inventario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; }
        .menu { margin: 20px 0; }
        .menu a { margin-right: 15px; text-decoration: none; padding: 10px; background: #007bff; color: white; border-radius: 5px; }
        .menu a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sistema de Consulta de Inventario</h1>
        <div>
            <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $user_role; ?>)</span>
            <a href="logout.php" style="margin-left: 15px;">Cerrar Sesión</a>
        </div>
    </div>

    <div class="menu">
        <a href="catalog.php">Catálogo de Productos</a>
        <a href="reports.php">Reportes</a>
        <?php if ($user_role === 'administrador'): ?>
            <a href="admin.php">Administración</a>
        <?php endif; ?>
    </div>

    <h2>Dashboard</h2>
    <p>Selecciona una opción del menú para comenzar.</p>
</body>
</html>