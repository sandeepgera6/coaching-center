<?php
require_once "../config.php";

// Require admin access
require_admin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    set_flash('error', 'Invalid user ID.');
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, username, full_name, role FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    set_flash('error', 'User not found.');
    header("Location: index.php");
    exit;
}

include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Edit User</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Users</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <i class="bi bi-pencil me-1"></i> Edit User Account
        </div>
        <div class="card-body">
            <form action="process.php" method="POST">
                <?php echo csrf_input(); ?>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" required
                        value="<?php echo htmlspecialchars($user['full_name']); ?>"
                        placeholder="Enter full name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" required
                        pattern="[a-zA-Z0-9_]{3,50}" title="3-50 characters, letters, numbers, underscore only"
                        value="<?php echo htmlspecialchars($user['username']); ?>"
                        placeholder="Enter username">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control"
                        minlength="6" placeholder="Leave blank to keep current password">
                    <div class="form-text">Leave blank to keep the current password.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control"
                        minlength="6" placeholder="Confirm new password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required
                        <?php echo ($user['id'] == $_SESSION['id']) ? 'disabled' : ''; ?>>
                        <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <?php if ($user['id'] == $_SESSION['id']): ?>
                        <input type="hidden" name="role" value="<?php echo $user['role']; ?>">
                        <div class="form-text text-warning">You cannot change your own role.</div>
                    <?php endif; ?>
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update User
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
