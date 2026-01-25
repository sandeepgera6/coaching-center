<?php
require_once "../config.php";
include "../includes/header.php";

// Financial summary
$total_fees_collected = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM fees_payments")->fetchColumn();
$total_students_enrolled = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_batches = $pdo->query("SELECT COUNT(*) FROM batches")->fetchColumn();

// Monthly fees collected
$monthly_fees = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM fees_payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE) AND YEAR(payment_date) = YEAR(CURRENT_DATE)")->fetchColumn();

// Attendance Summary (Last 30 Days)
$sql_att = "SELECT attendance_date,
            COUNT(CASE WHEN status='Present' THEN 1 END) as present,
            COUNT(CASE WHEN status='Absent' THEN 1 END) as absent,
            COUNT(*) as total
            FROM attendance
            WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY attendance_date
            ORDER BY attendance_date DESC
            LIMIT 15";
$attendance_data = $pdo->query($sql_att)->fetchAll();

// Calculate attendance rate
$att_totals = $pdo->query("SELECT
    COUNT(CASE WHEN status='Present' THEN 1 END) as total_present,
    COUNT(*) as total_records
    FROM attendance
    WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetch();
$attendance_rate = $att_totals['total_records'] > 0
    ? round(($att_totals['total_present'] / $att_totals['total_records']) * 100, 1)
    : 0;
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Reports</h1>
            <small class="text-muted">Analytics and data exports</small>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase mb-1">Total Students</div>
                            <div class="h4 mb-0"><?php echo number_format($total_students_enrolled); ?></div>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-people fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase mb-1">Total Fees Collected</div>
                            <div class="h4 mb-0 text-success">₹<?php echo number_format($total_fees_collected, 0); ?></div>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-cash-stack fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase mb-1">This Month</div>
                            <div class="h4 mb-0 text-info">₹<?php echo number_format($monthly_fees, 0); ?></div>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-calendar-check fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase mb-1">Attendance Rate (30d)</div>
                            <div class="h4 mb-0"><?php echo $attendance_rate; ?>%</div>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-graph-up fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Attendance Trends -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart me-1"></i> Attendance Trends (Last 30 Days)</span>
                </div>
                <div class="card-body">
                    <?php if ($attendance_data): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Present</th>
                                        <th>Absent</th>
                                        <th>Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attendance_data as $row):
                                        $rate = $row['total'] > 0 ? round(($row['present'] / $row['total']) * 100) : 0;
                                        $rate_class = $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger');
                                    ?>
                                        <tr>
                                            <td><?php echo date("d M Y", strtotime($row['attendance_date'])); ?></td>
                                            <td><span class="badge bg-success"><?php echo $row['present']; ?></span></td>
                                            <td><span class="badge bg-danger"><?php echo $row['absent']; ?></span></td>
                                            <td>
                                                <div class="progress" style="height: 20px; min-width: 80px;">
                                                    <div class="progress-bar bg-<?php echo $rate_class; ?>"
                                                         style="width: <?php echo $rate; ?>%">
                                                        <?php echo $rate; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-0">No attendance data in the last 30 days.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Export Section -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-download me-1"></i> Export Data
                </div>
                <div class="card-body">
                    <p class="text-muted small">Download data as CSV files for external analysis or backup.</p>

                    <div class="d-grid gap-2">
                        <a href="export.php?type=students" class="btn btn-outline-primary">
                            <i class="bi bi-people me-2"></i>Export Students
                        </a>
                        <a href="export.php?type=fees" class="btn btn-outline-success">
                            <i class="bi bi-cash-coin me-2"></i>Export Fees
                        </a>
                        <a href="export.php?type=attendance" class="btn btn-outline-info">
                            <i class="bi bi-calendar-check me-2"></i>Export Attendance
                        </a>
                    </div>

                    <hr>

                    <h6 class="mb-3">Quick Stats</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-collection text-primary me-2"></i>
                            <strong><?php echo $total_batches; ?></strong> Active Batches
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-people text-success me-2"></i>
                            <strong><?php echo $total_students_enrolled; ?></strong> Students Enrolled
                        </li>
                        <li>
                            <i class="bi bi-receipt text-info me-2"></i>
                            <strong><?php echo $pdo->query("SELECT COUNT(*) FROM fees_payments")->fetchColumn(); ?></strong> Payment Records
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>