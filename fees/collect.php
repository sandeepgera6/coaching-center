<?php
require_once "../config.php";
include "../includes/header.php";

$students = $pdo->query("SELECT id, name, phone FROM students ORDER BY name ASC")->fetchAll();
?>

<div class="container-fluid">
    <h1 class="mt-4">Collect Fees</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Fees</a></li>
        <li class="breadcrumb-item active">New Payment</li>
    </ol>

    <div class="card mb-4" style="max-width: 600px;">
        <div class="card-body">
            <form action="process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Select Student *</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Choose Student --</option>
                        <?php foreach ($students as $std): ?>
                            <option value="<?php echo $std['id']; ?>">
                                <?php echo htmlspecialchars($std['name']); ?> (
                                <?php echo $std['phone']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount (₹) *</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cheque">Cheque</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control" rows="2"
                        placeholder="e.g. Fees for Jan 2024"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Record Payment</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>