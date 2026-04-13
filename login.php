<?php
session_start();
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Try to find user in the database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // If user exists in DB, verify password
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    }
    // Default login fallback (admin / admin123)
    elseif ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 0; // 0 for default admin
        $_SESSION['username'] = 'admin';
        header("Location: index.php");
        exit;
    } 
    else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Student System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #1f1f2e, #2c2c44);
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-card {
    background-color: #2c3e50;
    border-radius: 15px;
    padding: 2rem;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}

.login-card h3 {
    margin-bottom: 1.5rem;
    color: #00bfa5;
    text-align: center;
    font-weight: 600;
}

input.form-control {
    border-radius: 8px;
    background-color: #f8f9fa;
    color: #1a1a2e;
    border: 1px solid #ccc;
    padding: 0.5rem;
    font-size: 0.95rem;
}
input.form-control:focus {
    background-color: #fff;
    border: 1px solid #00bfa5;
    box-shadow: 0 0 8px #00bfa5;
}

.btn-primary {
    background-color: #00bfa5;
    border: none;
    border-radius: 8px;
    font-weight: 600;
}
.btn-primary:hover {
    background-color: #009e8f;
}
.alert-danger {
    background-color: #ff5252;
    color: #fff;
    border: none;
    border-radius: 8px;
}
</style>
</head>
<body>

<div class="login-card">
    <h3><i class="fas fa-user-graduate me-2"></i>Student System Login</h3>
    <?php if($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Login</button>
    </form>
</div>

</body>
</html>