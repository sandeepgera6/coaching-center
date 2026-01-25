<?php
require_once "../config.php";
include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Create Batch</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Batches</a></li>
                    <li class="breadcrumb-item active">Create New</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card mb-4" style="max-width: 600px;">
        <div class="card-header">
            <i class="bi bi-collection me-1"></i> Batch Details
        </div>
        <div class="card-body">
            <form action="process.php" method="POST">
                <?php echo csrf_input(); ?>
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Batch Name <span class="text-danger">*</span></label>
                    <input type="text" name="batch_name" class="form-control"
                        placeholder="e.g. Class 10th Maths - Morning" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g. Mathematics">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Class / Standard</label>
                        <input type="text" name="class_standard" class="form-control" placeholder="e.g. 10th">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fee Amount (Monthly/Full) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" step="0.01" min="0" name="fee_amount" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Schedule Info</label>
                    <input type="text" name="schedule_info" class="form-control"
                        placeholder="e.g. Mon-Wed-Fri 4PM to 5PM">
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Create Batch
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
