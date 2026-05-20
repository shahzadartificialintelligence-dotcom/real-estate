<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Email is required.";
    } else {
        // Check if admin exists
        $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Generate a random new password (10 chars)
            $newPassword = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 10);
            
            // Hash password for DB
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            // Update in DB
            $stmt = $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$hashedPassword, $admin['id']]);

            // In real system → send via email
            $success = "Hello <strong>" . htmlspecialchars($admin['name']) . "</strong>,<br>
                        Your new password is: <strong>" . htmlspecialchars($newPassword) . "</strong>";
        } else {
            $error = "No admin account found with this email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recover Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    
        /* Main Content */
        .recover-container {
            padding: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 80px); /* Adjust height for the header */
        }
        
        .section-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }

        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 3rem;
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 2rem;
            color: #2c3e50;
        }

        .form-control, .btn {
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #1abc9c;
            border-color: #1abc9c;
            font-weight: 600;
            width: 100%;
            padding: 0.75rem;
            margin-top: 1rem;
        }

        .btn-primary:hover {
            background-color: #16a085;
            border-color: #16a085;
        }
        
        .alert {
            text-align: left;
            border-radius: 8px;
        }

        .back-link {
            color: #34495e;
            font-weight: 600;
            margin-top: 1rem;
            display: block;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #1abc9c;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php require_once('header.php');?>

<!-- Main Content -->
<div class="recover-container">
    <div class="login-card">
        <h2 class="mb-4">Recover Password</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" role="alert">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3 text-start">
                <label for="email" class="form-label">Enter your registered email:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fas fa-lock me-2"></i>Recover</button>
        </form>

        <a href="../login.php" class="back-link mt-3">Back to Login</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
