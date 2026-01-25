<?php
require_once "../config.php";

$batch_id = isset($_GET['batch_id']) ? intval($_GET['batch_id']) : 0;
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

if ($batch_id <= 0) {
    set_flash('error', 'Please select a batch.');
    header("Location: index.php");
    exit;
}

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    set_flash('error', 'Invalid date format.');
    header("Location: index.php");
    exit;
}

// Get Batch Details
$stmt_b = $pdo->prepare("SELECT * FROM batches WHERE id = ?");
$stmt_b->execute([$batch_id]);
$batch = $stmt_b->fetch();

if (!$batch) {
    set_flash('error', 'Batch not found.');
    header("Location: index.php");
    exit;
}

// Get Students in this batch with existing attendance
$sql = "SELECT s.id, s.name, s.phone, a.status as existing_status
        FROM students s
        JOIN student_batches sb ON s.id = sb.student_id
        LEFT JOIN attendance a ON s.id = a.student_id AND a.batch_id = sb.batch_id AND a.attendance_date = ?
        WHERE sb.batch_id = ?
        ORDER BY s.name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$date, $batch_id]);
$students = $stmt->fetchAll();

include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Mark Attendance</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Attendance</a></li>
                    <li class="breadcrumb-item active">Mark</li>
                </ol>
            </nav>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <!-- Batch Info -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <small class="text-muted d-block">Batch</small>
                    <strong><?php echo htmlspecialchars($batch['batch_name']); ?></strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Subject</small>
                    <strong><?php echo htmlspecialchars($batch['subject']) ?: '-'; ?></strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Date</small>
                    <strong><?php echo date("d M Y (l)", strtotime($date)); ?></strong>
                </div>
                <div class="col-md-2">
                    <small class="text-muted d-block">Students</small>
                    <strong><?php echo count($students); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-check me-1"></i> Student List</span>
            <?php if ($students): ?>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('Present')">
                        All Present
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="markAll('Absent')">
                        All Absent
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php if ($students): ?>
                <form action="save.php" method="POST" id="attendanceForm">
                    <?php echo csrf_input(); ?>
                    <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">
                    <input type="hidden" name="date" value="<?php echo $date; ?>">

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Student Name</th>
                                    <th width="300">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $counter = 1; foreach ($students as $std): ?>
                                    <?php $status = $std['existing_status'] ?? 'Absent'; ?>
                                    <tr>
                                        <td class="text-muted"><?php echo $counter++; ?></td>
                                        <td>
                                            <span class="fw-medium"><?php echo htmlspecialchars($std['name']); ?></span>
                                            <?php if ($std['phone']): ?>
                                                <small class="text-muted d-block"><?php echo htmlspecialchars($std['phone']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check status-radio"
                                                    name="status[<?php echo $std['id']; ?>]"
                                                    id="p_<?php echo $std['id']; ?>" value="Present"
                                                    <?php echo ($status == 'Present') ? 'checked' : ''; ?>>
                                                <label class="btn btn-outline-success" for="p_<?php echo $std['id']; ?>">
                                                    <i class="bi bi-check-lg me-1"></i>Present
                                                </label>

                                                <input type="radio" class="btn-check status-radio"
                                                    name="status[<?php echo $std['id']; ?>]"
                                                    id="a_<?php echo $std['id']; ?>" value="Absent"
                                                    <?php echo ($status == 'Absent') ? 'checked' : ''; ?>>
                                                <label class="btn btn-outline-danger" for="a_<?php echo $std['id']; ?>">
                                                    <i class="bi bi-x-lg me-1"></i>Absent
                                                </label>

                                                <input type="radio" class="btn-check status-radio"
                                                    name="status[<?php echo $std['id']; ?>]"
                                                    id="l_<?php echo $std['id']; ?>" value="Late"
                                                    <?php echo ($status == 'Late') ? 'checked' : ''; ?>>
                                                <label class="btn btn-outline-warning" for="l_<?php echo $std['id']; ?>">
                                                    <i class="bi bi-clock me-1"></i>Late
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-lg me-1"></i> Save Attendance
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
                    <h5>No Students in This Batch</h5>
                    <p class="text-muted">Add students to this batch before marking attendance.</p>
                    <a href="../batches/manage.php?id=<?php echo $batch_id; ?>" class="btn btn-primary">
                        Manage Batch Students
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function markAll(status) {
    document.querySelectorAll('.status-radio').forEach(radio => {
        if (radio.value === status) {
            radio.checked = true;
        }
    });
}
</script>

<?php include "../includes/footer.php"; ?>
