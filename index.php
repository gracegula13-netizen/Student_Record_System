<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Record System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #1f1f2e, #2c2c44);
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
}
.navbar-app { background-color: #0d3b4e; }
.navbar-app .navbar-brand, .navbar-app .navbar-text, .navbar-app .btn-outline-light { color: #fff; font-weight: 500; }
.card { border-radius: 15px; background-color: #2c3e50; box-shadow: 0 8px 16px rgba(0,0,0,0.5); color: #fff; }
.card-header { background-color: #00bfa5; font-weight: 500; border-radius: 15px 15px 0 0; padding: 0.5rem 1rem; color: #fff; }
input.form-control { border-radius: 10px; background-color: #f8f9fa; color: #1a1a2e; border: 1px solid #ccc; }
input.form-control:focus { background-color: #fff; box-shadow: 0 0 8px #00bfa5; border: 1px solid #00bfa5; }
.btn-success { background: #00bfa5; color: #1a1a2e; font-weight: 600; border-radius: 10px; border: none; }
.btn-success:hover { background: #009e8f; }
.btn-primary { background: #00acc1; border: none; border-radius: 10px; color: #fff; }
.btn-primary:hover { background: #008b99; }
.btn-danger { background: #ff5252; border: none; border-radius: 10px; color: #fff; }
.btn-danger:hover { background: #ff1f1f; }
.btn-info { background: #5bc0de; color: #1a1a2e; border-radius: 10px; border: none; }
.btn-info:hover { background: #31b0d5; }
.table { color: #1a1a2e; background-color: #e0f7fa; border-radius: 10px; overflow: hidden; }
.table thead { background-color: #00bfa5; color: #fff; }
.table-hover tbody tr:hover { background-color: #b2dfdb; }
.container { padding-bottom: 5px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-app mb-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-graduation-cap me-2"></i>Student System</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text me-3">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <!-- Add Student Form -->
    <div class="card mb-5">
        <div class="card-header">Add New Student</div>
        <div class="card-body">
            <form action="add.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                    <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                    <div class="col-md-3"><input type="text" name="course" class="form-control" placeholder="Course" required></div>
                    <div class="col-md-3 d-grid"><button type="submit" class="btn btn-success">Add Student</button></div>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Table -->
    <div class="card">
        <div class="card-header">Student List</div>
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($students): ?>
                        <?php foreach($students as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['course']) ?></td>
                                <td>
                                    <button class="btn btn-info btn-sm me-2" data-bs-toggle="modal" data-bs-target="#viewModal"
                                        data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['name']) ?>"
                                        data-email="<?= htmlspecialchars($row['email']) ?>" data-course="<?= htmlspecialchars($row['course']) ?>">
                                        View
                                    </button>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm me-2">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted">No students found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header" style="background-color:#00bfa5;">
        <h5 class="modal-title" id="viewModalLabel">Student Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>ID:</strong> <span id="modal-id"></span></p>
        <p><strong>Name:</strong> <span id="modal-name"></span></p>
        <p><strong>Email:</strong> <span id="modal-email"></span></p>
        <p><strong>Course:</strong> <span id="modal-course"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
var viewModal = document.getElementById('viewModal')
viewModal.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget
  document.getElementById('modal-id').textContent = button.getAttribute('data-id')
  document.getElementById('modal-name').textContent = button.getAttribute('data-name')
  document.getElementById('modal-email').textContent = button.getAttribute('data-email')
  document.getElementById('modal-course').textContent = button.getAttribute('data-course')
})
</script>
</body>
</html>