<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'] ?? '';
    $phone = trim($_POST['phone_number']);
    $address = trim($_POST['address']);

    if ($name === '' || $email === '' || $password === '' || $role === '') {
        $error = "Name, Email, Password, and Role are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already registered!";
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("
                    INSERT INTO users (name, email, role, phone, address, password, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), NULL)
                ");
                if ($stmt->execute([$name, $email, $role, $phone, $address, $hash])) {
                    $success = "Registration successful! You can now <a href='login.php'>login</a>.";
                } else {
                    $errorInfo = $stmt->errorInfo();
                    $error = "Database insert failed. SQLSTATE: {$errorInfo[0]}, Error Code: {$errorInfo[1]}, Message: {$errorInfo[2]}";
                }
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Real Estate Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {font-family: 'Poppins', sans-serif; background: linear-gradient(135deg,#1f2833,#3b4d61); color:#333; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;}
    .card {background:#fff; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.2); border:none; width:100%; max-width:600px;}
    .card-header {background:linear-gradient(to right,#34495e,#2c3e50); border-top-left-radius:20px; border-top-right-radius:20px; color:#fff; padding:2rem 1.5rem; font-size:1.5rem; font-weight:600; text-align:center;}
    .card-body {padding:2rem;}
    .form-control, .form-select {border-radius:10px; padding:1rem; background:#f4f7f9; border:1px solid #ddd;}
    .form-control:focus, .form-select:focus {border-color:#3498db; box-shadow:0 0 0 0.25rem rgba(52,152,219,0.25); background:#fff;}
    .btn-primary {background:linear-gradient(45deg,#3498db,#2980b9); border:none; border-radius:10px; padding:1rem; font-weight:600;}
    .btn-primary:hover {background:linear-gradient(45deg,#2980b9,#3498db); transform:translateY(-2px);}
    .alert {border-radius:10px; text-align:center;}
    .card-footer {text-align:center; background:none; border:none; padding-bottom:20px;}
</style>
</head>
<body>

<div class="card shadow">
    <div class="card-header">
        <i class="fas fa-user-plus me-2"></i>Create an Account
    </div>
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Phone Number</label>
                <input type="text" name="phone_number" class="form-control" placeholder="Enter your phone number" value="<?= htmlspecialchars($_POST['phone_number'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Address</label>
                <input type="text" name="address" class="form-control" placeholder="Enter your address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create a password" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Select Role --</option>
                    <option value="user" <?= (($_POST['role'] ?? '') == 'user') ? 'selected' : '' ?>>Buyer</option>
                    <option value="agent" <?= (($_POST['role'] ?? '') == 'agent') ? 'selected' : '' ?>>Agent</option>
                    <option value="owner" <?= (($_POST['role'] ?? '') == 'owner') ? 'selected' : '' ?>>Owner</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>
    <div class="card-footer">
        Already have an account? <a href="login.php" class="fw-bold">Login here</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
