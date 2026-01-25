<?php
require_once "../config.php";
include "../includes/header.php";

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * RECORDS_PER_PAGE;

// Get total count
$total_records = $pdo->query("SELECT COUNT(*) FROM fees_payments")->fetchColumn();
$total_pages = ceil($total_records / RECORDS_PER_PAGE);

// Get total amount
$total_amount = $pdo->query("SELECT SUM(amount) FROM fees_payments")->fetchColumn() ?: 0;

$sql = "SELECT f.*, s.name as student_name, s.phone
        FROM fees_payments f
        JOIN students s ON f.student_id = s.id
        ORDER BY f.payment_date DESC, f.id DESC
        LIMIT " . RECORDS_PER_PAGE . " OFFSET $offset";
$payments = $pdo->query($sql)->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Fees Management</h1>
            <small class="text-muted"><?php echo $total_records; ?> payments | Total: ₹<?php echo number_format($total_amount, 0); ?></small>
        </div>
        <a href="collect.php" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Collect Fees
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-cash-stack me-1"></i> Payment History
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Receipt #</th>
                            <th>Student</th>
                            <th>Amount (₹)</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Remarks</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($payments): ?>
                            <?php foreach ($payments as $pay): ?>
                                <tr>
                                    <td class="fw-medium">#<?php echo $pay['id']; ?></td>
                                    <td>
                                        <a href="../students/view.php?id=<?php echo $pay['student_id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($pay['student_name']); ?>
                                        </a>
                                        <small class="text-muted d-block"><?php echo htmlspecialchars($pay['phone']); ?></small>
                                    </td>
                                    <td class="fw-medium text-success">₹<?php echo number_format($pay['amount'], 2); ?></td>
                                    <td><?php echo date("d M Y", strtotime($pay['payment_date'])); ?></td>
                                    <td>
                                        <?php
                                        $method_badge = match($pay['payment_method']) {
                                            'Cash' => 'bg-success',
                                            'UPI' => 'bg-primary',
                                            'Bank Transfer' => 'bg-info',
                                            'Cheque' => 'bg-warning text-dark',
                                            default => 'bg-secondary'
                                        };
                                        ?>
                                        <span class="badge <?php echo $method_badge; ?>">
                                            <?php echo htmlspecialchars($pay['payment_method']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($pay['remarks']); ?></td>
                                    <td>
                                        <a href="receipt.php?id=<?php echo $pay['id']; ?>" class="btn btn-sm btn-outline-secondary" title="Print Receipt" target="_blank">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <a href="edit.php?id=<?php echo $pay['id']; ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="process.php" method="POST" class="delete-form" onsubmit="return confirmDelete(this, 'payment')">
                                            <?php echo csrf_input(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $pay['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    No payment records found. <a href="collect.php">Record your first payment</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-3">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
