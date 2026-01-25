<?php
require_once "../config.php";

// Any logged-in user can change their own password
require_login();

include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Change Password</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active">Security</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card" style="max-width: 500px;">
        <div class="card-header">
            <i class="bi bi-key me-1"></i> Update Your Password
        </div>
        <div class="card-body">
            <form action="process.php" method="POST">
                <?php echo csrf_input(); ?>
                <input type="hidden" name="action" value="change_password">

                <div class="mb-3">
                    <label class="form-label">Current Password <span class="text-danger">*</span></label>
                    <input type="password" name="current_password" class="form-control" required
                        placeholder="Enter your current password">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password <span class="text-danger">*</span></label>
                    <input type="password" name="new_password" class="form-control" required
                        minlength="6" placeholder="Enter new password">
                    <div class="form-text">Minimum 6 characters.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                    <input type="password" name="confirm_password" class="form-control" required
                        minlength="6" placeholder="Confirm new password">
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update Password
                    </button>
                    <a href="<?php echo get_base_url(); ?>/dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
