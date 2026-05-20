<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

// Fetch owner details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'owner'");
$stmt->execute([$_SESSION['user_id']]);
$owner = $stmt->fetch();

if (!$owner) {
    echo "Owner not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard</title>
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
        
        .dashboard-welcome {
            background: linear-gradient(135deg, #3498db, #1abc9c);
            color: #fff;
            padding: 4rem 2rem;
            border-radius: 15px;
            text-align: center;
            margin-top: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .dashboard-welcome h1 {
            font-weight: 700;
            font-size: 3rem;
        }

        .dashboard-welcome p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 1rem auto 0;
        }
        
        .dashboard-section {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
        }
        
        .info-card {
            background-color: #fff;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .info-card .icon {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .info-card h4 {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .info-card p {
            color: #7f8c8d;
        }
    </style>
</head>
<body>

<?php require_once('header.php'); ?>

<div class="container">
    <div class="dashboard-welcome">
        <h1>Welcome, <?= htmlspecialchars($owner['name']) ?></h1>
        <p>From here, you can manage your properties, respond to enquiries, and update your profile.</p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>