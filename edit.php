<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Get student data for editing
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        header("Location: index.php");
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $stmt = $pdo->prepare("UPDATE students SET name = :name, email = :email, course = :course WHERE id = :id");
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'course' => $course,
        'id' => $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1f1f2e, #2c2c44);
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar-app {
            background-color: #0d3b4e;
        }
        .navbar-app .navbar-brand,
        .navbar-app .navbar-text,
        .navbar-app .btn-outline-light {
            color: #fff;
            font-weight: 500;
        }

        /* Card */
        .card {
            border-radius: 12px;
            background-color: #2c3e50;
            box-shadow: 0 6px 12px rgba(0,0,0,0.4);
            color: #fff;
        }
        .card-header {
            background-color: #00bfa5;
            font-weight: 500;
            border-radius: 12px 12px 0 0;
            padding: 0.5rem 1rem;
        }

        /* Inputs */
        input.form-control {
            border-radius: 8px;
            background-color: #f8f9fa;
            color: #1a1a2e;
            border: 1px solid #ccc;
            padding: 0.4rem 0.6rem;
            font-size: 0.9rem;
        }
        input.form-control:focus {
            background-color: #fff;
            box-shadow: 0 0 6px #00bfa5;
            border: 1px solid #00bfa5;
        }

        /* Buttons */
        .btn-primary {
            background: #00acc1;
            border-radius: 8px;
            font-size: 0.9rem;
            border: none;
        }
        .btn-primary:hover { background: #008b99; }

        .btn-secondary {
            border-radius: 8px;
            font-size: 0.9rem;
        }

        /* Container spacing */
        .container {
            max-width: 700px;
            margin-top: 50px;
        }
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
    <div class="card">
        <div class="card-header">Edit Student</div>
        <div class="card-body p-3">
            <form method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">
                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Name" value="<?= htmlspecialchars($student['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($student['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="course" class="form-control" placeholder="Course" value="<?= htmlspecialchars($student['course']) ?>" required>
                </div>
                <div class="d-flex justify-content-between">
                    <button class="btn btn-primary">Update Student</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
</body>
</html>