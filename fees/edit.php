<?php
require_once "../config.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    set_flash('error', 'Invalid payment ID.');
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT f.*, s.name as student_name FROM fees_payments f JOIN students s ON f.student_id = s.id WHERE f.id = ?");
$stmt->execute([$id]);
$payment = $stmt->fetch();

if (!$payment) {
    set_flash('error', 'Payment not found.');
    header("Location: index.php");
    exit;
}

include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Edit Payment</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Fees</a></li>
                    <li class="breadcrumb-item active">Edit Receipt #<?php echo $payment['id']; ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card mb-4" style="max-width: 600px;">
        <div class="card-header">
            <i class="bi bi-pencil me-1"></i> Edit Payment Details
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-1"></i>
                Student: <strong><?php echo htmlspecialchars($payment['student_name']); ?></strong>
                <small class="d-block text-muted">Student cannot be changed. Create a new payment if needed.</small>
            </div>

            <form action="process.php" method="POST">
                <?php echo csrf_input(); ?>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $payment['id']; ?>">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control"
                            value="<?php echo $payment['payment_date']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required
                                value="<?php echo $payment['amount']; ?>">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="Cash" <?php echo $payment['payment_method'] == 'Cash' ? 'selected' : ''; ?>>Cash</option>
                        <option value="UPI" <?php echo $payment['payment_method'] == 'UPI' ? 'selected' : ''; ?>>UPI</option>
                        <option value="Bank Transfer" <?php echo $payment['payment_method'] == 'Bank Transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="Cheque" <?php echo $payment['payment_method'] == 'Cheque' ? 'selected' : ''; ?>>Cheque</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarks</label>
                    <textarea name="remarks" class="form-control" rows="2"><?php echo htmlspecialchars($payment['remarks']); ?></textarea>
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Update Payment
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
