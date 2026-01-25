<?php
require_once "../config.php";
include "../includes/header.php";

$sql = "SELECT b.*, (SELECT COUNT(*) FROM student_batches WHERE batch_id = b.id) as student_count FROM batches b ORDER BY b.id DESC";
$batches = $pdo->query($sql)->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Batches</h1>
            <small class="text-muted"><?php echo count($batches); ?> batches</small>
        </div>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Create Batch
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-collection me-1"></i> All Batches
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Batch Name</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>Fee (₹)</th>
                            <th>Schedule</th>
                            <th>Students</th>
                            <th width="200">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($batches): ?>
                            <?php foreach ($batches as $batch): ?>
                                <tr>
                                    <td><?php echo $batch['id']; ?></td>
                                    <td class="fw-medium"><?php echo htmlspecialchars($batch['batch_name']); ?></td>
                                    <td><?php echo htmlspecialchars($batch['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($batch['class_standard']); ?></td>
                                    <td><?php echo number_format($batch['fee_amount'], 0); ?></td>
                                    <td><?php echo htmlspecialchars($batch['schedule_info']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $batch['student_count']; ?></span>
                                    </td>
                                    <td>
                                        <a href="manage.php?id=<?php echo $batch['id']; ?>" class="btn btn-sm btn-outline-info" title="Manage Students">
                                            <i class="bi bi-people-fill"></i>
                                        </a>
                                        <a href="edit.php?id=<?php echo $batch['id']; ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="process.php" method="POST" class="delete-form" onsubmit="return confirmDelete(this, 'batch')">
                                            <?php echo csrf_input(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $batch['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    No batches found. <a href="add.php">Create your first batch</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
