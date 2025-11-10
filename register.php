<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$currentUser = currentUser();

if (!$currentUser || $currentUser['role'] !== 'Super Admin') {
    http_response_code(403);
    die('Access denied. Only super administrators can create new admin accounts.');
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'Admin';

    if ($username && $email && filter_var($email, FILTER_VALIDATE_EMAIL) && $password) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (username, email, password, role, created_at) VALUES (:username, :email, :password, :role, NOW())');
            $insert->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashed,
                ':role' => $role,
            ]);
            $success = 'New admin account created successfully!';
        }
    } else {
        $error = 'Please provide valid username, email, and password.';
    }
}

include __DIR__ . '/includes/admin_header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 fw-semibold mb-4">Register New Admin</h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error); ?></div>
                <?php elseif ($success): ?>
                    <div class="alert alert-success"><?= e($success); ?></div>
                <?php endif; ?>
                <form method="post" class="row g-3">
                    <div class="col-12">
                        <label for="username" class="form-label fw-medium">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="col-12">
                        <label for="password" class="form-label fw-medium">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="col-12">
                        <label for="role" class="form-label fw-medium">Role</label>
                        <select class="form-select" name="role" id="role">
                            <option value="Admin">Admin</option>
                            <option value="Editor">Editor</option>
                            <option value="Viewer">Viewer</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-theme">Create Account</button>
                        <a href="<?= BASE_PATH; ?>/admin/users.php" class="btn btn-outline-secondary ms-2">Back to Users</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/admin_footer.php'; ?>

