<?php
require_once "../config.php";
include "../includes/header.php";

// Simple reporting logic
$total_fees_collected = $pdo->query("SELECT SUM(amount) FROM fees_payments")->fetchColumn();
$total_students_enrolled = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

// Attendance Summary (Last 30 Days)
$sql_att = "SELECT attendance_date, 
            COUNT(CASE WHEN status='Present' THEN 1 END) as present,
            COUNT(CASE WHEN status='Absent' THEN 1 END) as absent
            FROM attendance 
            WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY attendance_date 
            ORDER BY attendance_date DESC";
$attendance_data = $pdo->query($sql_att)->fetchAll();

?>

<div class="container-fluid">
    <h1 class="mt-4">Reports</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Overview</li>
    </ol>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">Financial Summary</div>
                <div class="card-body">
                    <h5 class="card-title">Total Fees Collected</h5>
                    <p class="display-4 text-success">₹
                        <?php echo number_format($total_fees_collected, 2); ?>
                    </p>
                    <hr>
                    <p>Total Students Enrolled: <strong>
                            <?php echo $total_students_enrolled; ?>
                        </strong></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">Attendance Trends (Last 30 Days)</div>
                <div class="card-body">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Present</th>
                                <th>Absent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance_data as $row): ?>
                                <tr>
                                    <td>
                                        <?php echo date("d M Y", strtotime($row['attendance_date'])); ?>
                                    </td>
                                    <td>
                                        <?php echo $row['present']; ?>
                                    </td>
                                    <td>
                                        <?php echo $row['absent']; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5>Exports</h5>
                    <p>Export data to CSV for external analysis.</p>
                    <button class="btn btn-outline-primary"
                        onclick="alert('Export Student List logic would go here');">Export Student List</button>
                    <button class="btn btn-outline-success"
                        onclick="alert('Export Fees Report logic would go here');">Export Fees Report</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>