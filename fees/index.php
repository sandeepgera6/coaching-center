<?php
require_once "../config.php";
include "../includes/header.php";

$sql = "SELECT f.*, s.name as student_name, s.phone 
        FROM fees_payments f 
        JOIN students s ON f.student_id = s.id 
        ORDER BY f.payment_date DESC, f.id DESC";
$payments = $pdo->query($sql)->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1>Fees Management</h1>
        <a href="collect.php" class="btn btn-success"><i class="bi bi-currency-rupee"></i> Collect Fees</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-cash-stack me-1"></i> Payment History
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Receipt ID</th>
                            <th>Student</th>
                            <th>Amount (₹)</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $pay): ?>
                            <tr>
                                <td>#
                                    <?php echo $pay['id']; ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($pay['student_name']); ?>
                                    <small class="text-muted d-block">
                                        <?php echo $pay['phone']; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo number_format($pay['amount'], 2); ?>
                                </td>
                                <td>
                                    <?php echo date("d-m-Y", strtotime($pay['payment_date'])); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($pay['payment_method']); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($pay['remarks']); ?>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-secondary"
                                        onclick="alert('Print functionality would come here');"><i
                                            class="bi bi-printer"></i></a>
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