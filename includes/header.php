<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Determinar el archivo actual para marcar activo el menú
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmniStock - Sistema de Gestión</title>
    <!-- Incluir CSS principal -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Incluir iconos (Phosphor Icons para diseño más limpio) -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="ph ph-package" style="font-size: 2rem; color: var(--primary);"></i>
                <h2>OmniStock</h2>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="ph ph-squares-four" style="font-size: 1.2rem; margin-right: 0.5rem;"></i> Dashboard
                </a>
                <a href="products.php" class="nav-link <?= $current_page == 'products.php' ? 'active' : '' ?>">
                    <i class="ph ph-barcode" style="font-size: 1.2rem; margin-right: 0.5rem;"></i> Productos
                </a>
                <a href="customers.php" class="nav-link <?= $current_page == 'customers.php' ? 'active' : '' ?>">
                    <i class="ph ph-users" style="font-size: 1.2rem; margin-right: 0.5rem;"></i> Clientes
                </a>
                <a href="sales.php" class="nav-link <?= $current_page == 'sales.php' || $current_page == 'new_sale.php' ? 'active' : '' ?>">
                    <i class="ph ph-shopping-cart" style="font-size: 1.2rem; margin-right: 0.5rem;"></i> Ventas
                </a>
                <?php if($_SESSION['role_id'] == 1): // Solo admin ve usuarios ?>
                <a href="users.php" class="nav-link <?= $current_page == 'users.php' ? 'active' : '' ?>">
                    <i class="ph ph-user-gear" style="font-size: 1.2rem; margin-right: 0.5rem;"></i> Usuarios
                </a>
                <?php endif; ?>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="search-bar">
                    <!-- Placeholder para buscador u otra info -->
                </div>
                <div class="user-profile" style="display: flex; align-items: center; gap: 1rem;">
                    <span style="font-weight: 500;">Hola, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="logout.php" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        <i class="ph ph-sign-out" style="margin-right: 0.25rem;"></i> Salir
                    </a>
                </div>
            </header>

            <!-- Scrollable Content Area -->
            <div class="content-area">
