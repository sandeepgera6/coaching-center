<?php
require_once "../config.php";

// Require login for all actions
require_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request. Please try again.');
        header("Location: index.php");
        exit;
    }

    $action = $_POST['action'] ?? '';

    // Change password - any user can do this for themselves
    if ($action == 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validate
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            set_flash('error', 'All fields are required.');
            header("Location: change_password.php");
            exit;
        }

        if ($new_password !== $confirm_password) {
            set_flash('error', 'New passwords do not match.');
            header("Location: change_password.php");
            exit;
        }

        if (strlen($new_password) < 6) {
            set_flash('error', 'New password must be at least 6 characters.');
            header("Location: change_password.php");
            exit;
        }

        // Verify current password
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['id']]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($current_password, $user['password'])) {
            set_flash('error', 'Current password is incorrect.');
            header("Location: change_password.php");
            exit;
        }

        // Update password
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->execute([$hashed, $_SESSION['id']]);

        set_flash('success', 'Password changed successfully.');
        header("Location: " . get_base_url() . "/dashboard.php");
        exit;
    }

    // Admin-only actions below
    require_admin();

    if ($action == 'add') {
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'staff';

        // Validate
        if (empty($full_name) || empty($username) || empty($password)) {
            set_flash('error', 'Full name, username, and password are required.');
            header("Location: add.php");
            exit;
        }

        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            set_flash('error', 'Username must be 3-50 characters, letters, numbers, and underscore only.');
            header("Location: add.php");
            exit;
        }

        if ($password !== $confirm_password) {
            set_flash('error', 'Passwords do not match.');
            header("Location: add.php");
            exit;
        }

        if (strlen($password) < 6) {
            set_flash('error', 'Password must be at least 6 characters.');
            header("Location: add.php");
            exit;
        }

        if (!in_array($role, ['admin', 'staff'])) {
            $role = 'staff';
        }

        // Check if username already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            set_flash('error', 'Username already exists.');
            header("Location: add.php");
            exit;
        }

        // Create user
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $hashed, $full_name, $role]);

        set_flash('success', 'User created successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'staff';

        // Validate
        if (empty($full_name) || empty($username)) {
            set_flash('error', 'Full name and username are required.');
            header("Location: edit.php?id=$id");
            exit;
        }

        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            set_flash('error', 'Username must be 3-50 characters, letters, numbers, and underscore only.');
            header("Location: edit.php?id=$id");
            exit;
        }

        // If password is provided, validate it
        if (!empty($password)) {
            if ($password !== $confirm_password) {
                set_flash('error', 'Passwords do not match.');
                header("Location: edit.php?id=$id");
                exit;
            }
            if (strlen($password) < 6) {
                set_flash('error', 'Password must be at least 6 characters.');
                header("Location: edit.php?id=$id");
                exit;
            }
        }

        if (!in_array($role, ['admin', 'staff'])) {
            $role = 'staff';
        }

        // Check if username exists for other user
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $check->execute([$username, $id]);
        if ($check->fetch()) {
            set_flash('error', 'Username already exists.');
            header("Location: edit.php?id=$id");
            exit;
        }

        // Update user
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username=?, password=?, full_name=?, role=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $hashed, $full_name, $role, $id]);
        } else {
            $sql = "UPDATE users SET username=?, full_name=?, role=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $full_name, $role, $id]);
        }

        // Update session if editing self
        if ($id == $_SESSION['id']) {
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $full_name;
        }

        set_flash('success', 'User updated successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'delete') {
        $id = intval($_POST['id'] ?? 0);

        // Cannot delete yourself
        if ($id == $_SESSION['id']) {
            set_flash('error', 'You cannot delete your own account.');
            header("Location: index.php");
            exit;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'User deleted successfully.');
        }

        header("Location: index.php");
        exit;
    }
}

// Redirect back if accessed directly
header("Location: index.php");
exit;
