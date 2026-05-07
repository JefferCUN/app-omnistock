<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Verificar permisos de admin
if ($_SESSION['role_id'] != 1) {
    echo "<div class='alert alert-danger'>Acceso denegado. Solo administradores.</div>";
    require_once 'includes/footer.php';
    exit;
}

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Delete
if ($action == 'delete' && isset($_GET['id'])) {
    if ($_GET['id'] == $_SESSION['user_id']) {
        $error = "No puedes eliminar tu propio usuario.";
        $action = 'list';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $success = "Usuario eliminado exitosamente.";
            $action = 'list';
        } catch(PDOException $e) {
            $error = "Error al eliminar: " . $e->getMessage();
        }
    }
}

// Create / Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $role_id = $_POST['role_id'];
    $password = $_POST['password'];
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        try {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name=?, username=?, role_id=?, password=? WHERE id=?");
                $stmt->execute([$name, $username, $role_id, $hash, $_POST['id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name=?, username=?, role_id=? WHERE id=?");
                $stmt->execute([$name, $username, $role_id, $_POST['id']]);
            }
            $success = "Usuario actualizado.";
            $action = 'list';
        } catch(PDOException $e) {
            $error = "Error al actualizar: " . $e->getMessage();
        }
    } else {
        if (empty($password)) $error = "La contraseña es obligatoria para nuevos usuarios.";
        else {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, username, password, role_id) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $username, $hash, $role_id]);
                $success = "Usuario agregado exitosamente.";
                $action = 'list';
            } catch(PDOException $e) {
                $error = "Error al guardar (¿Usuario duplicado?): " . $e->getMessage();
            }
        }
    }
}

// Fetch for Edit
$user_edit = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $user_edit = $stmt->fetch();
}

$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Gestión de Usuarios</h2>
    <?php if ($action == 'list'): ?>
        <a href="users.php?action=add" class="btn btn-primary">
            <i class="ph ph-plus" style="margin-right: 0.5rem;"></i> Agregar Usuario
        </a>
    <?php else: ?>
        <a href="users.php" class="btn btn-secondary" style="background: var(--secondary); color: white;">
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
            <h3><?= $action == 'add' ? 'Nuevo Usuario' : 'Editar Usuario' ?></h3>
        </div>
        <form method="POST" action="users.php?action=<?= $action ?>">
            <?php if ($user_edit): ?>
                <input type="hidden" name="id" value="<?= $user_edit['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="name">Nombre Real</label>
                <input type="text" id="name" name="name" class="form-control" required value="<?= $user_edit ? htmlspecialchars($user_edit['name']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="username">Nombre de Usuario (Login)</label>
                <input type="text" id="username" name="username" class="form-control" required value="<?= $user_edit ? htmlspecialchars($user_edit['username']) : '' ?>">
            </div>
            <div class="form-group">
                <label for="role_id">Rol en el Sistema</label>
                <select id="role_id" name="role_id" class="form-control" required>
                    <?php foreach($roles as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= ($user_edit && $user_edit['role_id'] == $r['id']) ? 'selected' : '' ?>><?= htmlspecialchars($r['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Contraseña <?= $user_edit ? '(Dejar en blanco para no cambiar)' : '' ?></label>
                <input type="password" id="password" name="password" class="form-control" <?= $user_edit ? '' : 'required' ?>>
            </div>
            
            <button type="submit" class="btn btn-primary">Guardar Usuario</button>
        </form>
    </div>

<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Real</th>
                        <th>Usuario (Login)</th>
                        <th>Rol</th>
                        <th>Fecha de Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $users = $pdo->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id DESC")->fetchAll();
                    foreach ($users as $u): 
                    ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><span style="font-weight: 500; color: var(--primary);"><?= htmlspecialchars($u['username']) ?></span></td>
                        <td>
                            <span style="background: <?= $u['role_id'] == 1 ? '#e0e7ff' : '#ecfdf5' ?>; color: <?= $u['role_id'] == 1 ? '#3730a3' : '#065f46' ?>; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                <?= htmlspecialchars($u['role_name']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <a href="users.php?action=edit&id=<?= $u['id'] ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                <i class="ph ph-pencil-simple"></i>
                            </a>
                            <a href="users.php?action=delete&id=<?= $u['id'] ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;" onclick="return confirm('¿Estás seguro de eliminar este usuario?');">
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
