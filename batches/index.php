<?php
require_once "../config.php";
include "../includes/header.php";

$sql = "SELECT b.*, (SELECT COUNT(*) FROM student_batches WHERE batch_id = b.id) as student_count FROM batches b ORDER BY b.id DESC";
$batches = $pdo->query($sql)->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1>Batches</h1>
        <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Create Batch</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-collection me-1"></i> All Batches
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Batch Name</th>
                            <th>Subject</th>
                            <th>Class/Std</th>
                            <th>Fee (₹)</th>
                            <th>Schedule</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($batches as $batch): ?>
                            <tr>
                                <td>
                                    <?php echo $batch['id']; ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($batch['batch_name']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($batch['subject']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($batch['class_standard']); ?>
                                </td>
                                <td>
                                    <?php echo number_format($batch['fee_amount'], 2); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($batch['schedule_info']); ?>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?php echo $batch['student_count']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="manage.php?id=<?php echo $batch['id']; ?>"
                                        class="btn btn-sm btn-info text-white" title="Manage Students"><i
                                            class="bi bi-people-fill"></i> Manage</a>
                                    <a href="process.php?delete=<?php echo $batch['id']; ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this batch? All student associations and attendance will be lost.');"><i
                                            class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>