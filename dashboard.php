<?php
require_once "config.php";
include "includes/header.php";

// Fetch Stats
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_batches = $pdo->query("SELECT COUNT(*) FROM batches")->fetchColumn();
$today_attendance = $pdo->query("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND status = 'Present'")->fetchColumn();
$today_total = $pdo->query("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE()")->fetchColumn();
$monthly_fees = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM fees_payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE) AND YEAR(payment_date) = YEAR(CURRENT_DATE)")->fetchColumn();

// Recent payments
$recent_payments = $pdo->query("SELECT s.name, s.id as student_id, f.amount, f.payment_date, f.payment_method
    FROM fees_payments f
    JOIN students s ON f.student_id = s.id
    ORDER BY f.payment_date DESC, f.id DESC
    LIMIT 5")->fetchAll();

// Recent attendance
$recent_attendance = $pdo->query("SELECT b.batch_name, a.attendance_date, b.id as batch_id,
    COUNT(CASE WHEN a.status='Present' THEN 1 END) as present,
    COUNT(CASE WHEN a.status='Absent' THEN 1 END) as absent
    FROM attendance a
    JOIN batches b ON a.batch_id = b.id
    GROUP BY a.batch_id, a.attendance_date
    ORDER BY a.attendance_date DESC LIMIT 5")->fetchAll();

// Get user's name for greeting
$greeting = "Good ";
$hour = date('H');
if ($hour < 12) $greeting .= "Morning";
elseif ($hour < 17) $greeting .= "Afternoon";
else $greeting .= "Evening";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0"><?php echo $greeting; ?>, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>!</h1>
            <small class="text-muted">Here's what's happening at <?php echo APP_NAME; ?> today</small>
        </div>
        <div class="text-muted">
            <i class="bi bi-calendar3 me-1"></i> <?php echo date('l, F j, Y'); ?>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small text-uppercase">Total Students</div>
                            <div class="display-6 fw-bold"><?php echo number_format($total_students); ?></div>
                        </div>
                        <i class="bi bi-people-fill opacity-50" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <a href="students/index.php" class="card-footer bg-primary text-white text-decoration-none d-flex justify-content-between align-items-center border-top border-light border-opacity-25">
                    <span>View All Students</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small text-uppercase">Active Batches</div>
                            <div class="display-6 fw-bold"><?php echo number_format($total_batches); ?></div>
                        </div>
                        <i class="bi bi-collection-fill opacity-50" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <a href="batches/index.php" class="card-footer bg-success text-white text-decoration-none d-flex justify-content-between align-items-center border-top border-light border-opacity-25">
                    <span>Manage Batches</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small text-uppercase">Today's Attendance</div>
                            <div class="display-6 fw-bold">
                                <?php echo $today_attendance; ?>
                                <small class="fs-6">/ <?php echo $today_total; ?></small>
                            </div>
                        </div>
                        <i class="bi bi-calendar-check-fill opacity-50" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <a href="attendance/index.php" class="card-footer bg-info text-white text-decoration-none d-flex justify-content-between align-items-center border-top border-light border-opacity-25">
                    <span>Mark Attendance</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-dark small text-uppercase opacity-75">This Month's Fees</div>
                            <div class="display-6 fw-bold">₹<?php echo number_format($monthly_fees, 0); ?></div>
                        </div>
                        <i class="bi bi-cash-coin opacity-50" style="font-size: 3rem;"></i>
                    </div>
                </div>
                <a href="fees/index.php" class="card-footer bg-warning text-dark text-decoration-none d-flex justify-content-between align-items-center border-top border-dark border-opacity-25">
                    <span>Collect Fees</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-cash-stack me-1"></i> Recent Payments</span>
                    <a href="fees/index.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if ($recent_payments): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_payments as $row): ?>
                                        <tr>
                                            <td>
                                                <a href="students/view.php?id=<?php echo $row['student_id']; ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($row['name']); ?>
                                                </a>
                                            </td>
                                            <td class="text-success fw-medium">₹<?php echo number_format($row['amount'], 0); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['payment_method']); ?></span></td>
                                            <td class="text-muted"><?php echo date("d M", strtotime($row['payment_date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-0">No recent payments</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-check me-1"></i> Recent Attendance</span>
                    <a href="attendance/index.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if ($recent_attendance): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Batch</th>
                                        <th>Date</th>
                                        <th>Present</th>
                                        <th>Absent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_attendance as $row): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['batch_name']); ?></td>
                                            <td class="text-muted"><?php echo date("d M", strtotime($row['attendance_date'])); ?></td>
                                            <td><span class="badge bg-success"><?php echo $row['present']; ?></span></td>
                                            <td><span class="badge bg-danger"><?php echo $row['absent']; ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-0">No attendance marked yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightning me-1"></i> Quick Actions
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <a href="students/add.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-person-plus d-block fs-4 mb-1"></i>
                                Add Student
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="batches/add.php" class="btn btn-outline-success w-100">
                                <i class="bi bi-plus-circle d-block fs-4 mb-1"></i>
                                Create Batch
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="attendance/index.php" class="btn btn-outline-info w-100">
                                <i class="bi bi-clipboard-check d-block fs-4 mb-1"></i>
                                Mark Attendance
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="fees/collect.php" class="btn btn-outline-warning w-100">
                                <i class="bi bi-wallet2 d-block fs-4 mb-1"></i>
                                Collect Fees
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>