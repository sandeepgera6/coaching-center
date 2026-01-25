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

    $batch_id = intval($_POST['batch_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $statuses = $_POST['status'] ?? []; // Array of student_id => status

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        set_flash('error', 'Invalid date format.');
        header("Location: index.php");
        exit;
    }

    // Validate batch_id
    if ($batch_id <= 0) {
        set_flash('error', 'Invalid batch selected.');
        header("Location: index.php");
        exit;
    }

    if (!empty($statuses)) {
        // Prepare delete statement to clear existing records for this batch/date to handle updates
        $del_sql = "DELETE FROM attendance WHERE batch_id = ? AND attendance_date = ?";
        $del_stmt = $pdo->prepare($del_sql);
        $del_stmt->execute([$batch_id, $date]);

        // Insert new records
        $insert_sql = "INSERT INTO attendance (batch_id, student_id, attendance_date, status) VALUES (?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_sql);

        $valid_statuses = ['Present', 'Absent', 'Late'];
        foreach ($statuses as $student_id => $status) {
            $student_id = intval($student_id);
            if ($student_id > 0 && in_array($status, $valid_statuses)) {
                $insert_stmt->execute([$batch_id, $student_id, $date, $status]);
            }
        }

        set_flash('success', 'Attendance saved successfully.');
    } else {
        set_flash('warning', 'No attendance data to save.');
    }

    header("Location: index.php");
    exit;
}

// Redirect back if accessed directly
header("Location: index.php");
exit;
