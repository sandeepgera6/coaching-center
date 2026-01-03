<?php
require_once "../config.php";
include "../includes/header.php";

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    echo "<div class='container mt-5'>Student not found.</div>";
    include "../includes/footer.php";
    exit;
}
?>

<div class="container-fluid">
    <h1 class="mt-4">Edit Student</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Students</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4" style="max-width: 800px;">
        <div class="card-body">
            <form action="process.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Student Name *</label>
                        <input type="text" name="name" class="form-control"
                            value="<?php echo htmlspecialchars($student['name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?php echo htmlspecialchars($student['phone']); ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Guardian Name</label>
                        <input type="text" name="guardian_name" class="form-control"
                            value="<?php echo htmlspecialchars($student['guardian_name']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Guardian Phone</label>
                        <input type="text" name="guardian_phone" class="form-control"
                            value="<?php echo htmlspecialchars($student['guardian_phone']); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control"
                        value="<?php echo htmlspecialchars($student['email']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control"
                        rows="3"><?php echo htmlspecialchars($student['address']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>