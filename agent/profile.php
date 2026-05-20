<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in agent can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];

// Fetch agent details from users table
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'agent'");
$stmt->execute([$agent_id]);
$agent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$agent) {
    // Handle case where agent profile is not found
    header("Location: ../logout.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agent Profile</title>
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
            text-align: center;
        }

        .profile-icon {
            font-size: 5rem;
            color: #3498db;
            margin-bottom: 1.5rem;
        }
        
        .profile-card h2 {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .profile-info p {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            text-align: left;
        }
        
        .profile-info strong {
            color: #2c3e50;
            min-width: 120px; /* Aligns labels */
            display: inline-block;
        }

        .btn-edit {
            background-color: #1abc9c;
            border-color: #1abc9c;
            font-weight: 600;
            border-radius: 8px;
            padding: 12px 20px;
            transition: background-color 0.3s ease;
        }
        
        .btn-edit:hover {
            background-color: #16a085;
            border-color: #16a085;
        }
    </style>
</head>
<body>
<?php require_once('header.php'); ?>

<!-- Main Profile Content -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="profile-card">
                <i class="fas fa-user-circle profile-icon"></i>
                <h2><?= htmlspecialchars($agent['name']) ?></h2>
                <div class="profile-info">
                    <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> <?= htmlspecialchars($agent['email']) ?></p>
                    <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong> <?= htmlspecialchars($agent['phone']) ?></p>
                    <p><strong><i class="fas fa-map-marker-alt me-2"></i>Address:</strong> <?= htmlspecialchars($agent['address']) ?></p>
                    <p><strong><i class="fas fa-calendar-alt me-2"></i>Joined On:</strong> <?= htmlspecialchars($agent['created_at']) ?></p>
                </div>
                <div class="mt-4">
                    <a href="edit_profile.php" class="btn btn-edit"><i class="fas fa-edit me-2"></i>Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
