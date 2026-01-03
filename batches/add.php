<?php
require_once "../config.php";
include "../includes/header.php";
?>

<div class="container-fluid">
    <h1 class="mt-4">Create Batch</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Batches</a></li>
        <li class="breadcrumb-item active">Create New</li>
    </ol>

    <div class="card mb-4" style="max-width: 600px;">
        <div class="card-body">
            <form action="process.php" method="POST">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Batch Name *</label>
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
                    <label class="form-label">Fee Amount (Monthly/Full) *</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" step="0.01" name="fee_amount" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Schedule Info</label>
                    <input type="text" name="schedule_info" class="form-control"
                        placeholder="e.g. Mon-Wed-Fri 4PM to 5PM">
                </div>

                <button type="submit" class="btn btn-primary">Create Batch</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>