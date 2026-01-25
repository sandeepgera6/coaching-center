<?php
require_once "../config.php";

$batch_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($batch_id <= 0) {
    set_flash('error', 'Invalid batch ID.');
    header("Location: index.php");
    exit;
}

$batch = $pdo->prepare("SELECT * FROM batches WHERE id = ?");
$batch->execute([$batch_id]);
$batch_data = $batch->fetch();

if (!$batch_data) {
    set_flash('error', 'Batch not found.');
    header("Location: index.php");
    exit;
}

// Get students NOT in this batch for the dropdown
$sql_available_students = "SELECT * FROM students WHERE id NOT IN (SELECT student_id FROM student_batches WHERE batch_id = ?) ORDER BY name";
$stmt_avail = $pdo->prepare($sql_available_students);
$stmt_avail->execute([$batch_id]);
$available_students = $stmt_avail->fetchAll();

// Get students IN this batch
$sql_enrolled = "SELECT s.*, sb.id as link_id FROM students s JOIN student_batches sb ON s.id = sb.student_id WHERE sb.batch_id = ? ORDER BY s.name";
$stmt_enrolled = $pdo->prepare($sql_enrolled);
$stmt_enrolled->execute([$batch_id]);
$enrolled_students = $stmt_enrolled->fetchAll();

include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0"><?php echo htmlspecialchars($batch_data['batch_name']); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Batches</a></li>
                    <li class="breadcrumb-item active">Manage Students</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="edit.php?id=<?php echo $batch_id; ?>" class="btn btn-outline-warning">
                <i class="bi bi-pencil me-1"></i> Edit Batch
            </a>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <!-- Batch Info Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <small class="text-muted d-block">Subject</small>
                    <strong><?php echo htmlspecialchars($batch_data['subject']) ?: '-'; ?></strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Class</small>
                    <strong><?php echo htmlspecialchars($batch_data['class_standard']) ?: '-'; ?></strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Fee</small>
                    <strong>₹<?php echo number_format($batch_data['fee_amount'], 0); ?></strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Schedule</small>
                    <strong><?php echo htmlspecialchars($batch_data['schedule_info']) ?: '-'; ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Add Student to Batch -->
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person-plus-fill me-1"></i> Add Student to Batch
                </div>
                <div class="card-body">
                    <?php if ($available_students): ?>
                        <form action="process.php" method="POST">
                            <?php echo csrf_input(); ?>
                            <input type="hidden" name="action" value="assign_student">
                            <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">

                            <div class="mb-3">
                                <label class="form-label">Select Student</label>
                                <select name="student_id" class="form-select" required>
                                    <option value="">-- Choose Student --</option>
                                    <?php foreach ($available_students as $std): ?>
                                        <option value="<?php echo $std['id']; ?>">
                                            <?php echo htmlspecialchars($std['name']); ?>
                                            <?php if ($std['phone']): ?>(<?php echo htmlspecialchars($std['phone']); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-plus-lg me-1"></i> Add to Batch
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                            <p class="text-muted mb-0">All students are already enrolled in this batch.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Enrolled Students List -->
        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-check me-1"></i> Enrolled Students</span>
                    <span class="badge bg-primary"><?php echo count($enrolled_students); ?></span>
                </div>
                <div class="card-body">
                    <?php if ($enrolled_students): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th width="100">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($enrolled_students as $estd): ?>
                                        <tr>
                                            <td>
                                                <a href="../students/view.php?id=<?php echo $estd['id']; ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($estd['name']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars($estd['phone']); ?></td>
                                            <td>
                                                <form action="process.php" method="POST" class="delete-form"
                                                    onsubmit="return confirm('Remove this student from batch?');">
                                                    <?php echo csrf_input(); ?>
                                                    <input type="hidden" name="action" value="remove_student">
                                                    <input type="hidden" name="link_id" value="<?php echo $estd['link_id']; ?>">
                                                    <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-0">No students enrolled in this batch yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
