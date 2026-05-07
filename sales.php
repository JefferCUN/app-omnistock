<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Listado de ventas
$sales = $pdo->query("
    SELECT s.id, s.total, s.created_at, c.name as customer_name, u.name as user_name 
    FROM sales s 
    JOIN customers c ON s.customer_id = c.id 
    JOIN users u ON s.user_id = u.id 
    ORDER BY s.id DESC
")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Historial de Ventas</h2>
    <a href="new_sale.php" class="btn btn-success">
        <i class="ph ph-shopping-cart" style="margin-right: 0.5rem;"></i> Registrar Venta
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Factura</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Vendedor</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($sales) > 0): ?>
                    <?php foreach ($sales as $s): ?>
                    <tr>
                        <td><span style="font-family: monospace; font-weight: 600;">#<?= str_pad($s['id'], 6, '0', STR_PAD_LEFT) ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                        <td><?= htmlspecialchars($s['customer_name']) ?></td>
                        <td><?= htmlspecialchars($s['user_name']) ?></td>
                        <td style="font-weight: bold; color: var(--success);">$<?= number_format($s['total'], 2) ?></td>
                        <td>
                            <button class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="alert('Funcionalidad de ver detalle en construcción');">
                                <i class="ph ph-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                            No hay ventas registradas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
