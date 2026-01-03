<?php
require_once "../config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'add') {
        $sql = "INSERT INTO students (name, phone, guardian_name, guardian_phone, email, address) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['name'],
            $_POST['phone'],
            $_POST['guardian_name'],
            $_POST['guardian_phone'],
            $_POST['email'],
            $_POST['address']
        ]);
        header("Location: index.php?msg=added");

    } elseif ($action == 'edit') {
        $sql = "UPDATE students SET name=?, phone=?, guardian_name=?, guardian_phone=?, email=?, address=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['name'],
            $_POST['phone'],
            $_POST['guardian_name'],
            $_POST['guardian_phone'],
            $_POST['email'],
            $_POST['address'],
            $_POST['id']
        ]);
        header("Location: index.php?msg=updated");
    }

} elseif (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Delete student - this will cascade delete related data due to FK constraints
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=deleted");
}
?>