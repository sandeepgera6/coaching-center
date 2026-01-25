<?php
require_once "../config.php";

// Require authentication
require_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request. Please try again.');
        header("Location: index.php");
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        // Validate required fields
        if (!validate_required($_POST['name'])) {
            set_flash('error', 'Student name is required.');
            header("Location: add.php");
            exit;
        }

        // Validate phone numbers if provided
        if (!empty($_POST['phone']) && !validate_phone($_POST['phone'])) {
            set_flash('error', 'Invalid phone number format. Use 10-15 digits.');
            header("Location: add.php");
            exit;
        }
        if (!empty($_POST['guardian_phone']) && !validate_phone($_POST['guardian_phone'])) {
            set_flash('error', 'Invalid guardian phone number format. Use 10-15 digits.');
            header("Location: add.php");
            exit;
        }

        // Validate email if provided
        if (!empty($_POST['email']) && !validate_email($_POST['email'])) {
            set_flash('error', 'Invalid email format.');
            header("Location: add.php");
            exit;
        }

        $sql = "INSERT INTO students (name, phone, guardian_name, guardian_phone, email, address) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            trim($_POST['name']),
            trim($_POST['phone']),
            trim($_POST['guardian_name']),
            trim($_POST['guardian_phone']),
            trim($_POST['email']),
            trim($_POST['address'])
        ]);
        set_flash('success', 'Student added successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'edit') {
        $id = intval($_POST['id'] ?? 0);

        // Validate required fields
        if (!validate_required($_POST['name'])) {
            set_flash('error', 'Student name is required.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        // Validate phone numbers if provided
        if (!empty($_POST['phone']) && !validate_phone($_POST['phone'])) {
            set_flash('error', 'Invalid phone number format. Use 10-15 digits.');
            header("Location: edit.php?id=" . $id);
            exit;
        }
        if (!empty($_POST['guardian_phone']) && !validate_phone($_POST['guardian_phone'])) {
            set_flash('error', 'Invalid guardian phone number format. Use 10-15 digits.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        // Validate email if provided
        if (!empty($_POST['email']) && !validate_email($_POST['email'])) {
            set_flash('error', 'Invalid email format.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        $sql = "UPDATE students SET name=?, phone=?, guardian_name=?, guardian_phone=?, email=?, address=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            trim($_POST['name']),
            trim($_POST['phone']),
            trim($_POST['guardian_name']),
            trim($_POST['guardian_phone']),
            trim($_POST['email']),
            trim($_POST['address']),
            $id
        ]);
        set_flash('success', 'Student updated successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'delete') {
        // Delete via POST for security
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Student deleted successfully.');
        }
        header("Location: index.php");
        exit;
    }
}

// Redirect back if accessed directly
header("Location: index.php");
exit;
