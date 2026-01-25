<?php
require_once "../config.php";
include "../includes/header.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    set_flash('error', 'Invalid student ID.');
    header("Location: index.php");
    exit;
}

// Get student details
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    set_flash('error', 'Student not found.');
    header("Location: index.php");
    exit;
}

// Get enrolled batches
$batches_sql = "SELECT b.*, sb.id as link_id
                FROM batches b
                JOIN student_batches sb ON b.id = sb.batch_id
                WHERE sb.student_id = ?
                ORDER BY b.batch_name";
$batches_stmt = $pdo->prepare($batches_sql);
$batches_stmt->execute([$id]);
$batches = $batches_stmt->fetchAll();

// Get recent attendance (last 30 days)
$att_sql = "SELECT a.*, b.batch_name
            FROM attendance a
            JOIN batches b ON a.batch_id = b.id
            WHERE a.student_id = ?
            ORDER BY a.attendance_date DESC
            LIMIT 30";
$att_stmt = $pdo->prepare($att_sql);
$att_stmt->execute([$id]);
$attendance = $att_stmt->fetchAll();

// Get attendance stats
$att_stats_sql = "SELECT
                    COUNT(CASE WHEN status = 'Present' THEN 1 END) as present,
                    COUNT(CASE WHEN status = 'Absent' THEN 1 END) as absent,
                    COUNT(CASE WHEN status = 'Late' THEN 1 END) as late,
                    COUNT(*) as total
                  FROM attendance WHERE student_id = ?";
$att_stats_stmt = $pdo->prepare($att_stats_sql);
$att_stats_stmt->execute([$id]);
$att_stats = $att_stats_stmt->fetch();

// Get fee payments
$fees_sql = "SELECT * FROM fees_payments WHERE student_id = ? ORDER BY payment_date DESC LIMIT 20";
$fees_stmt = $pdo->prepare($fees_sql);
$fees_stmt->execute([$id]);
$payments = $fees_stmt->fetchAll();

// Get total fees paid
$total_fees = $pdo->prepare("SELECT SUM(amount) FROM fees_payments WHERE student_id = ?");
$total_fees->execute([$id]);
$total_paid = $total_fees->fetchColumn() ?: 0;
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0"><?php echo htmlspecialchars($student['name']); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Students</a></li>
                    <li class="breadcrumb-item active">View Profile</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Student Info Card -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person me-1"></i> Personal Information
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width: 80px; height: 80px;">
                            <span class="text-white fs-2 fw-bold">
                                <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                            </span>
                        </div>
                        <h5 class="mt-3 mb-1"><?php echo htmlspecialchars($student['name']); ?></h5>
                        <small class="text-muted">Student ID: #<?php echo $student['id']; ?></small>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Phone</small>
                        <strong><?php echo htmlspecialchars($student['phone']) ?: '-'; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Email</small>
                        <strong><?php echo htmlspecialchars($student['email']) ?: '-'; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Guardian</small>
                        <strong><?php echo htmlspecialchars($student['guardian_name']) ?: '-'; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Guardian Phone</small>
                        <strong><?php echo htmlspecialchars($student['guardian_phone']) ?: '-'; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Address</small>
                        <strong><?php echo htmlspecialchars($student['address']) ?: '-'; ?></strong>
                    </div>
                    <div>
                        <small class="text-muted d-block">Enrolled On</small>
                        <strong><?php echo date('d M Y', strtotime($student['created_at'])); ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats & Batches -->
        <div class="col-lg-8">
            <!-- Quick Stats -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h3 class="mb-0"><?php echo $att_stats['present'] ?? 0; ?></h3>
                            <small>Days Present</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h3 class="mb-0"><?php echo $att_stats['absent'] ?? 0; ?></h3>
                            <small>Days Absent</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h3 class="mb-0">₹<?php echo number_format($total_paid, 0); ?></h3>
                            <small>Total Fees Paid</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Batches -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-collection me-1"></i> Enrolled Batches</span>
                    <span class="badge bg-primary"><?php echo count($batches); ?></span>
                </div>
                <div class="card-body">
                    <?php if ($batches): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Batch</th>
                                        <th>Subject</th>
                                        <th>Class</th>
                                        <th>Schedule</th>
                                        <th>Fee</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($batches as $batch): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($batch['batch_name']); ?></td>
                                            <td><?php echo htmlspecialchars($batch['subject']); ?></td>
                                            <td><?php echo htmlspecialchars($batch['class_standard']); ?></td>
                                            <td><?php echo htmlspecialchars($batch['schedule_info']); ?></td>
                                            <td>₹<?php echo number_format($batch['fee_amount'], 0); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Not enrolled in any batch yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar-check me-1"></i> Recent Attendance (Last 30 Records)
                </div>
                <div class="card-body">
                    <?php if ($attendance): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Batch</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attendance as $att): ?>
                                        <tr>
                                            <td><?php echo date('d M Y', strtotime($att['attendance_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($att['batch_name']); ?></td>
                                            <td>
                                                <?php
                                                $badge_class = match($att['status']) {
                                                    'Present' => 'bg-success',
                                                    'Absent' => 'bg-danger',
                                                    'Late' => 'bg-warning text-dark',
                                                    default => 'bg-secondary'
                                                };
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <?php echo $att['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">No attendance records yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Fee Payment History -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-cash-coin me-1"></i> Fee Payment History
                </div>
                <div class="card-body">
                    <?php if ($payments): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Receipt #</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($payments as $pay): ?>
                                        <tr>
                                            <td>#<?php echo $pay['id']; ?></td>
                                            <td><?php echo date('d M Y', strtotime($pay['payment_date'])); ?></td>
                                            <td>₹<?php echo number_format($pay['amount'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($pay['payment_method']); ?></td>
                                            <td><?php echo htmlspecialchars($pay['remarks']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">No payment records yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
