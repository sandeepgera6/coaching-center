<?php
require_once "../config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'add') {
        $sql = "INSERT INTO batches (batch_name, subject, class_standard, fee_amount, schedule_info) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['batch_name'],
            $_POST['subject'],
            $_POST['class_standard'],
            $_POST['fee_amount'],
            $_POST['schedule_info']
        ]);
        header("Location: index.php?msg=added");

    } elseif ($action == 'assign_student') {
        $sql = "INSERT INTO student_batches (student_id, batch_id) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['student_id'],
            $_POST['batch_id']
        ]);
        header("Location: manage.php?id=" . $_POST['batch_id'] . "&msg=assigned");
    }

} elseif (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM batches WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=deleted");

} elseif (isset($_GET['remove_student'])) {
    $link_id = $_GET['remove_student'];
    $batch_id = $_GET['batch_id']; // For redirect

    $stmt = $pdo->prepare("DELETE FROM student_batches WHERE id = ?");
    $stmt->execute([$link_id]);
    header("Location: manage.php?id=$batch_id&msg=removed");
}
?>