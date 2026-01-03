<?php
require_once "../config.php";
include "../includes/header.php";

if (!isset($_GET['batch_id']) || !isset($_GET['date'])) {
    header("Location: index.php");
    exit;
}

$batch_id = $_GET['batch_id'];
$date = $_GET['date'];

// Get Batch Details
$stmt_b = $pdo->prepare("SELECT * FROM batches WHERE id = ?");
$stmt_b->execute([$batch_id]);
$batch = $stmt_b->fetch();

// Get Students in this batch
// Left join with existing attendance for this date to pre-fill
$sql = "SELECT s.id, s.name, s.phone, a.status as existing_status
        FROM students s 
        JOIN student_batches sb ON s.id = sb.student_id 
        LEFT JOIN attendance a ON s.id = a.student_id AND a.batch_id = sb.batch_id AND a.attendance_date = ?
        WHERE sb.batch_id = ?
        ORDER BY s.name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$date, $batch_id]);
$students = $stmt->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Mark Attendance</h1>
    <h5 class="text-muted">Batch:
        <?php echo htmlspecialchars($batch['batch_name']); ?> | Date:
        <?php echo date("d-m-Y", strtotime($date)); ?>
    </h5>

    <div class="card mb-4 mt-3">
        <div class="card-body">
            <form action="save.php" method="POST">
                <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">
                <input type="hidden" name="date" value="<?php echo $date; ?>">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($students): ?>
                                <?php foreach ($students as $std): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($std['name']); ?>
                                            <small class="text-muted d-block">
                                                <?php echo $std['phone']; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php
                                            $status = $std['existing_status'] ?? 'Absent'; // Default to Absent if not set
                                            ?>
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="status[<?php echo $std['id']; ?>]"
                                                    id="p_<?php echo $std['id']; ?>" value="Present" <?php echo ($status == 'Present') ? 'checked' : ''; ?>>
                                                <label class="btn btn-outline-success"
                                                    for="p_<?php echo $std['id']; ?>">Present</label>

                                                <input type="radio" class="btn-check" name="status[<?php echo $std['id']; ?>]"
                                                    id="a_<?php echo $std['id']; ?>" value="Absent" <?php echo ($status == 'Absent') ? 'checked' : ''; ?>>
                                                <label class="btn btn-outline-danger"
                                                    for="a_<?php echo $std['id']; ?>">Absent</label>

                                                <input type="radio" class="btn-check" name="status[<?php echo $std['id']; ?>]"
                                                    id="l_<?php echo $std['id']; ?>" value="Late" <?php echo ($status == 'Late') ? 'checked' : ''; ?>>
                                                <label class="btn btn-outline-warning"
                                                    for="l_<?php echo $std['id']; ?>">Late</label>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="text-center text-danger">No students found in this batch. Please
                                        add students first.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($students): ?>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Attendance</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>