<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Obtener estadísticas
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$total_sales_count = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$total_sales_sum = $pdo->query("SELECT SUM(total) FROM sales")->fetchColumn();
if (!$total_sales_sum) $total_sales_sum = 0;

// Obtener productos con bajo stock
$low_stock = $pdo->query("SELECT name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Dashboard</h2>
    <a href="new_sale.php" class="btn btn-success">
        <i class="ph ph-plus" style="margin-right: 0.5rem;"></i> Nueva Venta
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-title">Ventas Totales</div>
        <div class="stat-value">$<?= number_format($total_sales_sum, 2) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Productos en Inventario</div>
        <div class="stat-value"><?= number_format($total_products) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Clientes Registrados</div>
        <div class="stat-value"><?= number_format($total_customers) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Transacciones</div>
        <div class="stat-value"><?= number_format($total_sales_count) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 style="font-weight: 600; color: var(--text-main);">Alertas de Inventario (Bajo Stock)</h3>
    </div>
    <div class="table-responsive">
        <?php if (count($low_stock) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock Actual</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($low_stock as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td style="font-weight: 600;"><?= $item['stock'] ?></td>
                    <td>
                        <span style="background: var(--danger); color: white; padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.75rem;">Reabastecer</span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p style="color: var(--text-muted);">Todo el inventario cuenta con stock suficiente.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
