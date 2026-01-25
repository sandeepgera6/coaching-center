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

    $action = $_POST['action'] ?? 'add';

    if ($action == 'add') {
        // Validate student
        $student_id = intval($_POST['student_id'] ?? 0);
        if ($student_id <= 0) {
            set_flash('error', 'Please select a student.');
            header("Location: collect.php");
            exit;
        }

        // Validate amount
        $amount = floatval($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            set_flash('error', 'Amount must be greater than zero.');
            header("Location: collect.php");
            exit;
        }

        // Validate date
        $payment_date = $_POST['payment_date'] ?? '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $payment_date)) {
            set_flash('error', 'Invalid payment date.');
            header("Location: collect.php");
            exit;
        }

        $sql = "INSERT INTO fees_payments (student_id, amount, payment_method, payment_date, remarks) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $student_id,
            $amount,
            trim($_POST['payment_method'] ?? 'Cash'),
            $payment_date,
            trim($_POST['remarks'] ?? '')
        ]);

        set_flash('success', 'Payment recorded successfully. Receipt #' . $pdo->lastInsertId());
        header("Location: index.php");
        exit;

    } elseif ($action == 'edit') {
        $id = intval($_POST['id'] ?? 0);

        // Validate amount
        $amount = floatval($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            set_flash('error', 'Amount must be greater than zero.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        // Validate date
        $payment_date = $_POST['payment_date'] ?? '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $payment_date)) {
            set_flash('error', 'Invalid payment date.');
            header("Location: edit.php?id=" . $id);
            exit;
        }

        $sql = "UPDATE fees_payments SET amount=?, payment_method=?, payment_date=?, remarks=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $amount,
            trim($_POST['payment_method'] ?? 'Cash'),
            $payment_date,
            trim($_POST['remarks'] ?? ''),
            $id
        ]);

        set_flash('success', 'Payment updated successfully.');
        header("Location: index.php");
        exit;

    } elseif ($action == 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM fees_payments WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Payment record deleted.');
        }
        header("Location: index.php");
        exit;
    }
}

// Redirect back if accessed directly
header("Location: index.php");
exit;
