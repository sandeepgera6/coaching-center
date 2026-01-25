<?php
require_once "../config.php";
include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Add Student</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Students</a></li>
                    <li class="breadcrumb-item active">Add New</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card mb-4" style="max-width: 800px;">
        <div class="card-header">
            <i class="bi bi-person-plus me-1"></i> Student Information
        </div>
        <div class="card-body">
            <form action="process.php" method="POST">
                <?php echo csrf_input(); ?>
                <input type="hidden" name="action" value="add">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Student Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                            placeholder="Enter student's full name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control"
                            pattern="[0-9]{10,15}" title="Phone number should be 10-15 digits"
                            placeholder="e.g., 9876543210">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Guardian Name</label>
                        <input type="text" name="guardian_name" class="form-control"
                            placeholder="Parent/Guardian name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Guardian Phone</label>
                        <input type="tel" name="guardian_phone" class="form-control"
                            pattern="[0-9]{10,15}" title="Phone number should be 10-15 digits"
                            placeholder="e.g., 9876543210">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control"
                        placeholder="e.g., student@example.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="3"
                        placeholder="Full address"></textarea>
                </div>

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Student
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
