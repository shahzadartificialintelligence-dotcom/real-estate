<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];

// Fetch owner details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$owner_id]);
$owner = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$owner) {
    echo "⚠️ Owner profile not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Owner Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }
        
        /* Profile Card */
        .profile-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            margin-top: 3rem;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .profile-header h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        .profile-details li {
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .profile-details li strong {
            color: #555;
            font-weight: 600;
        }
        
        .btn-edit {
            background-color: #3498db;
            border-color: #3498db;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 12px 20px;
            transition: background-color 0.3s ease;
        }

        .btn-edit:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
    </style>
</head>
<body>
<?php require_once('header.php'); ?>
<!-- Main Profile Content -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="profile-card">
                <div class="profile-header">
                    <i class="fas fa-user-circle" style="font-size: 4rem; color: #2c3e50;"></i>
                    <h2 class="mt-3"><?= htmlspecialchars($owner['name']) ?></h2>
                </div>
                <ul class="list-unstyled profile-details">
                    <li><strong>Email:</strong> <?= htmlspecialchars($owner['email']) ?></li>
                    <li><strong>Phone:</strong> <?= htmlspecialchars($owner['phone']) ?></li>
                    <li><strong>Address:</strong> <?= htmlspecialchars($owner['address']) ?></li>
                    <li><strong>Joined:</strong> <?= htmlspecialchars($owner['created_at']) ?></li>
                </ul>
                <div class="d-grid mt-4">
                    <a href="edit_profile.php" class="btn btn-edit"><i class="fas fa-edit me-2"></i>Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
