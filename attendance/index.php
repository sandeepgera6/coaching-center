<?php
require_once "../config.php";
include "../includes/header.php";

$batches = $pdo->query("SELECT * FROM batches ORDER BY id DESC")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Attendance</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Select Batch</li>
    </ol>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar-check me-1"></i> Mark Attendance
                </div>
                <div class="card-body">
                    <form action="mark.php" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Select Batch</label>
                            <select name="batch_id" class="form-select" required>
                                <option value="">-- Choose Batch --</option>
                                <?php foreach ($batches as $batch): ?>
                                    <option value="<?php echo $batch['id']; ?>">
                                        <?php echo htmlspecialchars($batch['batch_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary">Proceed</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-clock-history me-1"></i> Recent Attendance History
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Batch</th>
                                <th>Date</th>
                                <th>Present</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_hist = "SELECT b.batch_name, a.attendance_date, COUNT(CASE WHEN a.status='Present' THEN 1 END) as present_count 
                                         FROM attendance a 
                                         JOIN batches b ON a.batch_id = b.id 
                                         GROUP BY a.batch_id, a.attendance_date 
                                         ORDER BY a.attendance_date DESC LIMIT 5";
                            $stmt_hist = $pdo->query($sql_hist);
                            while ($row = $stmt_hist->fetch()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['batch_name']) . "</td>";
                                echo "<td>" . date("d-m-Y", strtotime($row['attendance_date'])) . "</td>";
                                echo "<td>" . $row['present_count'] . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>