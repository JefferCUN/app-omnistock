<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    
    if (empty($customer_id) || empty($product_ids)) {
        $error = "Debe seleccionar un cliente y al menos un producto.";
    } else {
        try {
            // Iniciar Transacción (Atómica)
            $pdo->beginTransaction();
            
            // 1. Calcular total y verificar stock
            $total_sale = 0;
            $items_to_insert = [];
            
            for ($i = 0; $i < count($product_ids); $i++) {
                $pid = $product_ids[$i];
                $qty = (int)$quantities[$i];
                
                if ($qty <= 0) continue;
                
                // Obtener datos del producto (bloqueando fila para concurrencia)
                $stmt = $pdo->prepare("SELECT price, stock, name FROM products WHERE id = ? FOR UPDATE");
                $stmt->execute([$pid]);
                $product = $stmt->fetch();
                
                if (!$product) throw new Exception("Producto no encontrado.");
                if ($product['stock'] < $qty) throw new Exception("Stock insuficiente para: " . $product['name']);
                
                $subtotal = $product['price'] * $qty;
                $total_sale += $subtotal;
                
                $items_to_insert[] = [
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'price' => $product['price'],
                    'subtotal' => $subtotal
                ];
            }
            
            if ($total_sale <= 0) throw new Exception("El total de la venta debe ser mayor a 0.");
            
            // 2. Insertar cabecera de la venta
            $stmt = $pdo->prepare("INSERT INTO sales (customer_id, user_id, total) VALUES (?, ?, ?)");
            $stmt->execute([$customer_id, $_SESSION['user_id'], $total_sale]);
            $sale_id = $pdo->lastInsertId();
            
            // 3. Insertar detalles y descontar stock
            $stmt_detail = $pdo->prepare("INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            
            foreach ($items_to_insert as $item) {
                // Insertar detalle
                $stmt_detail->execute([$sale_id, $item['product_id'], $item['quantity'], $item['price'], $item['subtotal']]);
                // Actualizar stock
                $stmt_stock->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Confirmar Transacción
            $pdo->commit();
            $success = "Venta registrada exitosamente. Total: $" . number_format($total_sale, 2);
            
        } catch(Exception $e) {
            // Revertir en caso de error
            $pdo->rollBack();
            $error = "Error al procesar la venta: " . $e->getMessage();
        }
    }
}

// Obtener datos para los select
$customers = $pdo->query("SELECT id, name, document FROM customers ORDER BY name")->fetchAll();
// Solo productos con stock > 0
$products = $pdo->query("SELECT id, code, name, price, stock FROM products WHERE stock > 0 ORDER BY name")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Nueva Venta</h2>
    <a href="sales.php" class="btn btn-secondary" style="background: var(--secondary); color: white;">
        <i class="ph ph-arrow-left" style="margin-right: 0.5rem;"></i> Volver
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form id="saleForm" method="POST" action="new_sale.php">
    <!-- Selección de Cliente -->
    <div class="card" style="margin-bottom: 1rem;">
        <div class="card-header" style="margin-bottom: 0.5rem;">
            <h3 style="font-size: 1.1rem;">1. Seleccionar Cliente</h3>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <select name="customer_id" class="form-control" required>
                <option value="">-- Seleccione un Cliente --</option>
                <?php foreach($customers as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['document'] . ' - ' . $c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Agregar Productos -->
    <div class="card" style="margin-bottom: 1rem;">
        <div class="card-header" style="margin-bottom: 1rem;">
            <h3 style="font-size: 1.1rem;">2. Agregar Productos</h3>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; align-items: flex-end;">
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label>Producto</label>
                <select id="product_selector" class="form-control">
                    <option value="">-- Buscar Producto --</option>
                    <?php foreach($products as $p): ?>
                        <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-stock="<?= $p['stock'] ?>">
                            <?= htmlspecialchars($p['code'] . ' - ' . $p['name'] . ' (Stock: ' . $p['stock'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="width: 100px; margin-bottom: 0;">
                <label>Cant.</label>
                <input type="number" id="qty_selector" class="form-control" value="1" min="1">
            </div>
            <button type="button" id="btn_add_product" class="btn btn-primary" style="height: 42px;">
                <i class="ph ph-plus"></i> Agregar
            </button>
        </div>

        <div class="table-responsive">
            <table id="sale_table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th style="width: 120px;">Precio Unit.</th>
                        <th style="width: 100px;">Cantidad</th>
                        <th style="width: 120px;">Subtotal</th>
                        <th style="width: 80px;"></th>
                    </tr>
                </thead>
                <tbody id="sale_body">
                    <!-- Filas dinámicas aquí -->
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; font-weight: bold; font-size: 1.2rem;">TOTAL:</td>
                        <td colspan="2" style="font-weight: bold; font-size: 1.2rem; color: var(--success);" id="grand_total">
                            $0.00
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <div style="text-align: right;">
        <button type="submit" class="btn btn-success" style="font-size: 1.1rem; padding: 1rem 2rem;">
            <i class="ph ph-check-circle" style="margin-right: 0.5rem;"></i> Confirmar Venta
        </button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
