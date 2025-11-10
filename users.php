<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = getPDO();
$currentUser = currentUser();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int) ($_POST['user_id'] ?? 0);

    if (isset($_POST['update_role'])) {
        $role = $_POST['role'] ?? 'Viewer';

        if ($userId === $currentUser['id']) {
            $error = 'You cannot change your own role.';
        } else {
            $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
            $stmt->execute([':role' => $role, ':id' => $userId]);
            $success = 'User role updated successfully.';
        }
    }

    if (isset($_POST['delete_user'])) {
        if ($userId === $currentUser['id']) {
            $error = 'You cannot delete your own account.';
        } else {
            $stmt = $pdo->prepare('SELECT role FROM users WHERE id = :id');
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch();

            if ($user && $user['role'] === 'Viewer') {
                $pdo->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $userId]);
                $success = 'Inactive user removed.';
            } else {
                $error = 'Only inactive (Viewer) users can be deleted.';
            }
        }
    }
}

$users = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-semibold mb-0">Users</h2>
        <small class="text-muted">Manage admin and editorial team</small>
    </div>
    <?php if ($currentUser['role'] === 'Super Admin'): ?>
        <a href="<?= BASE_PATH; ?>/admin/register.php" class="btn btn-theme btn-rounded">
            <i class="fa-solid fa-user-plus me-2"></i>Add Admin
        </a>
    <?php endif; ?>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error); ?></div>
<?php elseif ($success): ?>
    <div class="alert alert-success"><?= e($success); ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive table-rounded">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($user['username']); ?></td>
                        <td><?= e($user['email']); ?></td>
                        <td>
                            <span class="badge text-bg-light text-primary"><?= e($user['role']); ?></span>
                        </td>
                        <td><?= date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td class="text-end">
                            <form method="post" class="d-inline-flex align-items-center gap-2">
                                <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                                <select name="role" class="form-select form-select-sm" <?= $user['id'] === $currentUser['id'] ? 'disabled' : ''; ?>>
                                    <?php foreach (['Super Admin', 'Admin', 'Editor', 'Viewer'] as $role): ?>
                                        <option value="<?= $role; ?>" <?= $user['role'] === $role ? 'selected' : ''; ?>>
                                            <?= $role; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_role" class="btn btn-outline-secondary btn-sm" <?= $user['id'] === $currentUser['id'] ? 'disabled' : ''; ?>>
                                    Update
                                </button>
                                <button type="submit" name="delete_user" class="btn btn-outline-danger btn-sm" <?= $user['role'] === 'Viewer' && $user['id'] !== $currentUser['id'] ? '' : 'disabled'; ?>>
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$users): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

