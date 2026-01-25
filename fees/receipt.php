<?php
require_once "../config.php";
require_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die('Invalid receipt ID.');
}

$stmt = $pdo->prepare("
    SELECT f.*, s.name as student_name, s.phone, s.guardian_name, s.address
    FROM fees_payments f
    JOIN students s ON f.student_id = s.id
    WHERE f.id = ?
");
$stmt->execute([$id]);
$payment = $stmt->fetch();

if (!$payment) {
    die('Payment not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #<?php echo $payment['id']; ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .receipt-card { box-shadow: none !important; border: 1px solid #ddd !important; }
        }

        body {
            background-color: #f5f5f5;
            padding: 20px;
        }

        .receipt-card {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .receipt-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .receipt-header h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .receipt-body {
            padding: 25px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
        }

        .receipt-row:last-child {
            border-bottom: none;
        }

        .receipt-label {
            color: #666;
            font-size: 0.9rem;
        }

        .receipt-value {
            font-weight: 600;
            text-align: right;
        }

        .amount-highlight {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }

        .amount-highlight .amount {
            font-size: 2rem;
            font-weight: 700;
            color: #28a745;
        }

        .receipt-footer {
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 0.85rem;
            color: #666;
        }

        .receipt-stamp {
            display: inline-block;
            border: 2px solid #28a745;
            color: #28a745;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
            transform: rotate(-5deg);
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="no-print mb-3 text-center">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i> Print Receipt
        </button>
        <a href="index.php" class="btn btn-outline-secondary">Back to Fees</a>
    </div>

    <div class="receipt-card">
        <div class="receipt-header">
            <h1><?php echo APP_NAME; ?></h1>
            <small>Fee Payment Receipt</small>
        </div>

        <div class="receipt-body">
            <div class="text-center mb-3">
                <h4 class="text-muted">Receipt #<?php echo str_pad($payment['id'], 6, '0', STR_PAD_LEFT); ?></h4>
            </div>

            <div class="receipt-row">
                <span class="receipt-label">Date</span>
                <span class="receipt-value"><?php echo date('d M Y', strtotime($payment['payment_date'])); ?></span>
            </div>

            <div class="receipt-row">
                <span class="receipt-label">Student Name</span>
                <span class="receipt-value"><?php echo htmlspecialchars($payment['student_name']); ?></span>
            </div>

            <?php if ($payment['phone']): ?>
            <div class="receipt-row">
                <span class="receipt-label">Phone</span>
                <span class="receipt-value"><?php echo htmlspecialchars($payment['phone']); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($payment['guardian_name']): ?>
            <div class="receipt-row">
                <span class="receipt-label">Guardian</span>
                <span class="receipt-value"><?php echo htmlspecialchars($payment['guardian_name']); ?></span>
            </div>
            <?php endif; ?>

            <div class="receipt-row">
                <span class="receipt-label">Payment Method</span>
                <span class="receipt-value"><?php echo htmlspecialchars($payment['payment_method']); ?></span>
            </div>

            <?php if ($payment['remarks']): ?>
            <div class="receipt-row">
                <span class="receipt-label">Remarks</span>
                <span class="receipt-value"><?php echo htmlspecialchars($payment['remarks']); ?></span>
            </div>
            <?php endif; ?>

            <div class="amount-highlight">
                <small class="d-block text-muted">Amount Paid</small>
                <span class="amount">₹<?php echo number_format($payment['amount'], 2); ?></span>
            </div>

            <div class="text-center">
                <span class="receipt-stamp">PAID</span>
            </div>
        </div>

        <div class="receipt-footer">
            <p class="mb-1">Thank you for your payment!</p>
            <small>Generated on <?php echo date('d M Y, h:i A'); ?></small>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</body>
</html>
