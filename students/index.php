<?php
require_once "../config.php";
include "../includes/header.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where_clause = "";
$params = [];

if ($search) {
    $where_clause = " WHERE name LIKE :search OR phone LIKE :search OR guardian_phone LIKE :search";
    $params[':search'] = "%$search%";
}

$sql = "SELECT * FROM students $where_clause ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1>Students</h1>
        <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Student</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <i class="bi bi-people me-1"></i> Student List
                </div>
                <div class="col-md-6">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm me-2"
                            placeholder="Search by name or phone..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Search</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Guardian</th>
                            <th>Guardian Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td>
                                        <?php echo $student['id']; ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($student['name']); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($student['phone']); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($student['guardian_name']); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($student['guardian_phone']); ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-warning"><i
                                                class="bi bi-pencil"></i></a>
                                        <a href="process.php?delete=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>