<?php
require_once "../config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $batch_id = $_POST['batch_id'];
    $date = $_POST['date'];
    $statuses = $_POST['status']; // Array of student_id => status

    if (!empty($statuses)) {
        // Prepare delete statement to clear existing records for this batch/date to handle updates
        $del_sql = "DELETE FROM attendance WHERE batch_id = ? AND attendance_date = ?";
        $del_stmt = $pdo->prepare($del_sql);
        $del_stmt->execute([$batch_id, $date]);

        // Insert new records
        $insert_sql = "INSERT INTO attendance (batch_id, student_id, attendance_date, status) VALUES (?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_sql);

        foreach ($statuses as $student_id => $status) {
            $insert_stmt->execute([$batch_id, $student_id, $date, $status]);
        }
    }

    header("Location: index.php?msg=saved");
} else {
    header("Location: index.php");
}
?>