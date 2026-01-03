<?php
require_once "../config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $sql = "INSERT INTO fees_payments (student_id, amount, payment_method, payment_date, remarks) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['student_id'],
        $_POST['amount'],
        $_POST['payment_method'],
        $_POST['payment_date'],
        $_POST['remarks']
    ]);

    header("Location: index.php?msg=collected");

} else {
    header("Location: index.php");
}
?>