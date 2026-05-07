<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Delete
if ($action == 'delete' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $success = "Cliente eliminado exitosamente.";
        $action = 'list';
    } catch(PDOException $e) {
        $error = "Error al eliminar: " . $e->getMessage();
    }
}

// Create / Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $document = trim($_POST['document']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE customers SET document=?, name=?, email=?, phone=?, address=? WHERE id=?");
            $stmt->execute([$document, $name, $email, $phone, $address, $_POST['id']]);
            $success = "Cliente actualizado.";
            $action = 'list';
        } catch(PDOException $e) {
            $error = "Error al actualizar: " . $e->getMessage();
        }
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO customers (document, name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$document, $name, $email, $phone, $address]);
            $success = "Cliente agregado exitosamente.";
            $action = 'list';
        } catch(PDOException $e) {
            $error = "Error al guardar (¿Documento duplicado?): " . $e->getMessage();
        }
    }
}

// Fetch for Edit
$customer = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $customer = $stmt->fetch();
}

?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Gestión de Clientes</h2>
    <?php if ($action == 'list'): ?>
        <a href="customers.php?action=add" class="btn btn-primary">
            <i class="ph ph-plus" style="margin-right: 0.5rem;"></i> Agregar Cliente
        </a>
    <?php else: ?>
        <a href="customers.php" class="btn btn-secondary" style="background: var(--secondary); color: white;">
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
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3><?= $action == 'add' ? 'Nuevo Cliente' : 'Editar Cliente' ?></h3>
        </div>
        <form method="POST" action="customers.php?action=<?= $action ?>">
            <?php if ($customer): ?>
                <input type="hidden" name="id" value="<?= $customer['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="document">Documento de Identidad (DNI/NIT)</label>
                <input type="text" id="document" name="document" class="form-control" required value="<?= $customer ? htmlspecialchars($customer['document']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input type="text" id="name" name="name" class="form-control" required value="<?= $customer ? htmlspecialchars($customer['name']) : '' ?>">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= $customer ? htmlspecialchars($customer['email']) : '' ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="<?= $customer ? htmlspecialchars($customer['phone']) : '' ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="address">Dirección</label>
                <textarea id="address" name="address" class="form-control" rows="2"><?= $customer ? htmlspecialchars($customer['address']) : '' ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Guardar Cliente</button>
        </form>
    </div>

<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $customers = $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
                    foreach ($customers as $c): 
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($c['document']) ?></td>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td>
                            <a href="customers.php?action=edit&id=<?= $c['id'] ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                <i class="ph ph-pencil-simple"></i>
                            </a>
                            <a href="customers.php?action=delete&id=<?= $c['id'] ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="return confirm('¿Estás seguro de eliminar este cliente?');">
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
