<?php
require_once "../config.php";
include "../includes/header.php";

$batches = $pdo->query("SELECT * FROM batches ORDER BY batch_name ASC")->fetchAll();

// Get recent attendance history
$sql_hist = "SELECT b.batch_name, a.attendance_date, b.id as batch_id,
             COUNT(CASE WHEN a.status='Present' THEN 1 END) as present_count,
             COUNT(CASE WHEN a.status='Absent' THEN 1 END) as absent_count,
             COUNT(*) as total
             FROM attendance a
             JOIN batches b ON a.batch_id = b.id
             GROUP BY a.batch_id, a.attendance_date
             ORDER BY a.attendance_date DESC LIMIT 10";
$history = $pdo->query($sql_hist)->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Attendance</h1>
            <small class="text-muted">Mark and track student attendance</small>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-calendar-check me-1"></i> Mark Attendance
                </div>
                <div class="card-body">
                    <form action="mark.php" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Select Batch <span class="text-danger">*</span></label>
                            <select name="batch_id" class="form-select" required>
                                <option value="">-- Choose Batch --</option>
                                <?php foreach ($batches as $batch): ?>
                                    <option value="<?php echo $batch['id']; ?>">
                                        <?php echo htmlspecialchars($batch['batch_name']); ?>
                                        (<?php echo htmlspecialchars($batch['subject']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control"
                                value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-right me-1"></i> Proceed to Mark
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-1"></i> Recent Attendance</span>
                </div>
                <div class="card-body">
                    <?php if ($history): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Batch</th>
                                        <th>Date</th>
                                        <th>Present</th>
                                        <th>Absent</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $row): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['batch_name']); ?></td>
                                            <td><?php echo date("d M Y", strtotime($row['attendance_date'])); ?></td>
                                            <td><span class="badge bg-success"><?php echo $row['present_count']; ?></span></td>
                                            <td><span class="badge bg-danger"><?php echo $row['absent_count']; ?></span></td>
                                            <td>
                                                <a href="mark.php?batch_id=<?php echo $row['batch_id']; ?>&date=<?php echo $row['attendance_date']; ?>"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-0">No attendance records yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
