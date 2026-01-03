<?php
require_once "../config.php";
include "../includes/header.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$batch_id = $_GET['id'];
$batch = $pdo->prepare("SELECT * FROM batches WHERE id = ?");
$batch->execute([$batch_id]);
$batch_data = $batch->fetch();
if (!$batch_data)
    die("Batch not found");

// Get students NOT in this batch for the dropdown
$sql_available_students = "SELECT * FROM students WHERE id NOT IN (SELECT student_id FROM student_batches WHERE batch_id = ?)";
$stmt_avail = $pdo->prepare($sql_available_students);
$stmt_avail->execute([$batch_id]);
$available_students = $stmt_avail->fetchAll();

// Get students IN this batch
$sql_enrolled = "SELECT s.*, sb.id as link_id FROM students s JOIN student_batches sb ON s.id = sb.student_id WHERE sb.batch_id = ?";
$stmt_enrolled = $pdo->prepare($sql_enrolled);
$stmt_enrolled->execute([$batch_id]);
$enrolled_students = $stmt_enrolled->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Manage Batch:
        <?php echo htmlspecialchars($batch_data['batch_name']); ?>
    </h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Batches</a></li>
        <li class="breadcrumb-item active">Manage Students</li>
    </ol>

    <div class="row">
        <!-- Add Student to Batch -->
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <i class="bi bi-person-plus-fill me-1"></i> Add Student to Batch
                </div>
                <div class="card-body">
                    <form action="process.php" method="POST">
                        <input type="hidden" name="action" value="assign_student">
                        <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">

                        <div class="mb-3">
                            <label class="form-label">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Choose Student --</option>
                                <?php foreach ($available_students as $std): ?>
                                    <option value="<?php echo $std['id']; ?>">
                                        <?php echo htmlspecialchars($std['name']); ?> (
                                        <?php echo $std['phone']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Add to Batch</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Enrolled Students List -->
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-list-check me-1"></i> Enrolled Students (
                    <?php echo count($enrolled_students); ?>)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($enrolled_students): ?>
                                    <?php foreach ($enrolled_students as $estd): ?>
                                        <tr>
                                            <td>
                                                <?php echo htmlspecialchars($estd['name']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($estd['phone']); ?>
                                            </td>
                                            <td>
                                                <a href="process.php?remove_student=<?php echo $estd['link_id']; ?>&batch_id=<?php echo $batch_id; ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Remove student from batch?');">Remove</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No students in this batch yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>