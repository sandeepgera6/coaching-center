<?php
require_once "../config.php";
require_login();

$type = isset($_GET['type']) ? $_GET['type'] : '';

switch ($type) {
    case 'students':
        // Export all students
        $students = $pdo->query("SELECT id, name, phone, guardian_name, guardian_phone, email, address, created_at FROM students ORDER BY name")->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=students_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel

        // Header row
        fputcsv($output, ['ID', 'Name', 'Phone', 'Guardian Name', 'Guardian Phone', 'Email', 'Address', 'Enrolled Date']);

        foreach ($students as $row) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['phone'],
                $row['guardian_name'],
                $row['guardian_phone'],
                $row['email'],
                $row['address'],
                date('d-m-Y', strtotime($row['created_at']))
            ]);
        }

        fclose($output);
        exit;

    case 'fees':
        // Export all fee payments
        $payments = $pdo->query("
            SELECT f.id, s.name as student_name, s.phone, f.amount, f.payment_method, f.payment_date, f.remarks
            FROM fees_payments f
            JOIN students s ON f.student_id = s.id
            ORDER BY f.payment_date DESC
        ")->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=fees_report_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel

        fputcsv($output, ['Receipt ID', 'Student Name', 'Phone', 'Amount', 'Payment Method', 'Date', 'Remarks']);

        foreach ($payments as $row) {
            fputcsv($output, [
                '#' . $row['id'],
                $row['student_name'],
                $row['phone'],
                $row['amount'],
                $row['payment_method'],
                date('d-m-Y', strtotime($row['payment_date'])),
                $row['remarks']
            ]);
        }

        fclose($output);
        exit;

    case 'attendance':
        // Get date range if provided
        $from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01'); // First day of current month
        $to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

        $attendance = $pdo->prepare("
            SELECT a.attendance_date, b.batch_name, s.name as student_name, s.phone, a.status
            FROM attendance a
            JOIN batches b ON a.batch_id = b.id
            JOIN students s ON a.student_id = s.id
            WHERE a.attendance_date BETWEEN ? AND ?
            ORDER BY a.attendance_date DESC, b.batch_name, s.name
        ");
        $attendance->execute([$from, $to]);
        $records = $attendance->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=attendance_' . $from . '_to_' . $to . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel

        fputcsv($output, ['Date', 'Batch', 'Student Name', 'Phone', 'Status']);

        foreach ($records as $row) {
            fputcsv($output, [
                date('d-m-Y', strtotime($row['attendance_date'])),
                $row['batch_name'],
                $row['student_name'],
                $row['phone'],
                $row['status']
            ]);
        }

        fclose($output);
        exit;

    default:
        set_flash('error', 'Invalid export type.');
        header('Location: index.php');
        exit;
}
