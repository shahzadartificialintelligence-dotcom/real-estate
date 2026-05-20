<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in user can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $pdo->prepare("SELECT id, name, email, role, phone, address, created_at, updated_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "❌ User not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - User Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }
        
        /* Profile Card Styling */
        .profile-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 1rem;
        }

        .profile-header h2 {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .profile-info th, .profile-info td {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .profile-info th {
            color: #6c757d;
            font-weight: 600;
        }
        
        .profile-info td {
            font-weight: 400;
            color: #34495e;
        }

        .profile-info tr:last-child th,
        .profile-info tr:last-child td {
            border-bottom: none;
        }
        
        .profile-buttons .btn {
            border-radius: 8px;
            font-weight: 600;
        }

    </style>
</head>
<body>

<?php require_once('header.php');?> 
<!-- Main Profile Content -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="profile-card">
                <div class="profile-header">
                    <h2><i class="fas fa-user-circle me-2"></i>My Profile</h2>
                </div>
                <div class="table-responsive">
                    <table class="table profile-info">
                        <tbody>
                            <tr>
                                <th scope="row">Full Name</th>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Email</th>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Role</th>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Phone</th>
                                <td><?= htmlspecialchars($user['phone']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Address</th>
                                <td><?= htmlspecialchars($user['address']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Joined</th>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Last Updated</th>
                                <td><?= htmlspecialchars($user['updated_at'] ?? 'Never') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end profile-buttons mt-4">
                    <a href="edit_profile.php" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i> Edit Profile
                    </a>
                    <a href="change_password.php" class="btn btn-outline-secondary">
                        <i class="fas fa-key me-1"></i> Change Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
