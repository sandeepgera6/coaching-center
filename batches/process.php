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
        if (!validate_required($_POST['batch_name'])) {
            set_flash('error', 'Batch name is required.');
            header("Location: add.php");
            exit;
        }

        // Validate fee amount
        if (!empty($_POST['fee_amount']) && !validate_positive_number($_POST['fee_amount'])) {
            set_flash('error', 'Fee amount must be a positive number.');
            header("Location: add.php");
            exit;
        }

        $sql = "INSERT INTO batches (batch_name, subject, class_standard, fee_amount, schedule_info) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            trim($_POST['batch_name']),
            trim($_POST['subject']),
            trim($_POST['class_standard']),
            floatval($_POST['fee_amount']),
            trim($_POST['schedule_info'])
        ]);
        set_flash('success', 'Batch created successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'edit') {
        $id = intval($_POST['id'] ?? 0);

        // Validate required fields
        if (!validate_required($_POST['batch_name'])) {
            set_flash('error', 'Batch name is required.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        // Validate fee amount
        if (!empty($_POST['fee_amount']) && !validate_positive_number($_POST['fee_amount'])) {
            set_flash('error', 'Fee amount must be a positive number.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        $sql = "UPDATE batches SET batch_name=?, subject=?, class_standard=?, fee_amount=?, schedule_info=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            trim($_POST['batch_name']),
            trim($_POST['subject']),
            trim($_POST['class_standard']),
            floatval($_POST['fee_amount']),
            trim($_POST['schedule_info']),
            $id
        ]);
        set_flash('success', 'Batch updated successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'assign_student') {
        $student_id = intval($_POST['student_id'] ?? 0);
        $batch_id = intval($_POST['batch_id'] ?? 0);

        // Check for duplicate assignment
        $check_sql = "SELECT id FROM student_batches WHERE student_id = ? AND batch_id = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$student_id, $batch_id]);

        if ($check_stmt->fetch()) {
            set_flash('warning', 'Student is already assigned to this batch.');
            header("Location: manage.php?id=" . $batch_id);
            exit;
        }

        $sql = "INSERT INTO student_batches (student_id, batch_id) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $batch_id]);
        set_flash('success', 'Student assigned to batch successfully.');
        header("Location: manage.php?id=" . $batch_id);
        exit;

    } elseif ($action == 'delete') {
        // Delete via POST for security
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM batches WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Batch deleted successfully.');
        }
        header("Location: index.php");
        exit;

    } elseif ($action == 'remove_student') {
        $link_id = intval($_POST['link_id'] ?? 0);
        $batch_id = intval($_POST['batch_id'] ?? 0);

        if ($link_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM student_batches WHERE id = ?");
            $stmt->execute([$link_id]);
            set_flash('success', 'Student removed from batch.');
        }
        header("Location: manage.php?id=" . $batch_id);
        exit;
    }
}

// Redirect back if accessed directly
header("Location: index.php");
exit;
