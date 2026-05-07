<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Procesar Delete
if ($action == 'delete' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $success = "Producto eliminado exitosamente.";
        $action = 'list';
    } catch(PDOException $e) {
        $error = "Error al eliminar: " . $e->getMessage();
    }
}

// Procesar Formulario Crear/Editar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim($_POST['code']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Update
        try {
            $stmt = $pdo->prepare("UPDATE products SET code=?, name=?, description=?, price=?, stock=? WHERE id=?");
            $stmt->execute([$code, $name, $description, $price, $stock, $_POST['id']]);
            $success = "Producto actualizado.";
            $action = 'list';
        } catch(PDOException $e) {
            $error = "Error al actualizar: " . $e->getMessage();
        }
    } else {
        // Create
        try {
            $stmt = $pdo->prepare("INSERT INTO products (code, name, description, price, stock) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$code, $name, $description, $price, $stock]);
            $success = "Producto agregado exitosamente.";
            $action = 'list';
        } catch(PDOException $e) {
            $error = "Error al guardar (¿El código ya existe?): " . $e->getMessage();
        }
    }
}

// Obtener datos si es Edit
$product = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
}

?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Gestión de Productos</h2>
    <?php if ($action == 'list'): ?>
        <a href="products.php?action=add" class="btn btn-primary">
            <i class="ph ph-plus" style="margin-right: 0.5rem;"></i> Agregar Producto
        </a>
    <?php else: ?>
        <a href="products.php" class="btn btn-secondary" style="background: var(--secondary); color: white;">
            <i class="ph ph-arrow-left" style="margin-right: 0.5rem;"></i> Volver
        </a>
    <?php endif; ?>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($action == 'add' || $action == 'edit'): ?>
    <!-- Formulario Crear/Editar -->
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3><?= $action == 'add' ? 'Nuevo Producto' : 'Editar Producto' ?></h3>
        </div>
        <form method="POST" action="products.php?action=<?= $action ?>">
            <?php if ($product): ?>
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="code">Código del Producto (SKU)</label>
                <input type="text" id="code" name="code" class="form-control" required value="<?= $product ? htmlspecialchars($product['code']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="name">Nombre</label>
                <input type="text" id="name" name="name" class="form-control" required value="<?= $product ? htmlspecialchars($product['name']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea id="description" name="description" class="form-control" rows="3"><?= $product ? htmlspecialchars($product['description']) : '' ?></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="price">Precio de Venta</label>
                    <input type="number" step="0.01" id="price" name="price" class="form-control" required value="<?= $product ? htmlspecialchars($product['price']) : '' ?>">
                </div>
                <div class="form-group">
                    <label for="stock">Stock Inicial</label>
                    <input type="number" id="stock" name="stock" class="form-control" required value="<?= $product ? htmlspecialchars($product['stock']) : '0' ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Guardar Producto</button>
        </form>
    </div>

<?php else: ?>
    <!-- Listado de Productos -->
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
                    foreach ($products as $p): 
                    ?>
                    <tr>
                        <td><span style="font-family: monospace; background: var(--background); padding: 0.2rem 0.5rem; border-radius: 4px;"><?= htmlspecialchars($p['code']) ?></span></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td>$<?= number_format($p['price'], 2) ?></td>
                        <td>
                            <?php if($p['stock'] <= 5): ?>
                                <span style="color: var(--danger); font-weight: bold;"><?= $p['stock'] ?></span>
                            <?php else: ?>
                                <?= $p['stock'] ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="products.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                <i class="ph ph-pencil-simple"></i>
                            </a>
                            <a href="products.php?action=delete&id=<?= $p['id'] ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="return confirm('¿Estás seguro de eliminar este producto?');">
                                <i class="ph ph-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
