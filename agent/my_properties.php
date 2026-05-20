<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in agent can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];

// Fetch properties with city name
$sql = "SELECT p.*, c.city_name 
        FROM properties p
        LEFT JOIN cities c ON p.city_id = c.id
        WHERE p.agent_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$agent_id]);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Properties - Agent Panel</title>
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
     
        .container {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }
        
        h2 {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .property-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            transform-style: preserve-3d;
            border: none;
            text-align: center;
        }

        .property-card:hover {
            transform: translateY(-10px) rotateY(5deg) scale(1.03);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .property-card h3 {
            font-weight: 600;
            color: #34495e;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .property-card p {
            margin-bottom: 0.5rem;
            color: #555;
        }

        .property-card img {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .property-actions .btn {
            margin-right: 10px;
            border-radius: 8px;
        }
        
        .property-actions .btn-info {
            background-color: #3498db;
            border-color: #3498db;
            color: #fff;
        }
        
        .property-actions .btn-info:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .property-actions .btn-warning {
            background-color: #f39c12;
            border-color: #f39c12;
            color: #fff;
        }
        
        .property-actions .btn-warning:hover {
            background-color: #e67e22;
            border-color: #e67e22;
        }
        
        .property-actions .btn-danger {
            background-color: #e74c3c;
            border-color: #e74c3c;
            color: #fff;
        }
        
        .property-actions .btn-danger:hover {
            background-color: #c0392b;
            border-color: #c0392b;
        }
        
        .property-card a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<?php require_once('header.php'); ?>

<div class="container">
    <h2>📋 My Properties</h2>
    <div class="row mt-4">
        <?php if ($properties): ?>
            <?php foreach ($properties as $prop): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="property-card">
                        <?php if (!empty($prop['image'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($prop['image']) ?>" alt="Property Image">
                        <?php else: ?>
                            <img src="../assets/images/no-image.png" alt="No Image">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($prop['title']) ?></h3>
                        <p><strong><i class="fas fa-map-marker-alt me-1"></i>Location:</strong> <?= htmlspecialchars($prop['city_name'] ?? 'N/A') ?></p>
                        <p><strong><i class="fas fa-dollar-sign me-1"></i>Price:</strong> $<?= number_format($prop['price']) ?></p>
                        <p><strong>Status:</strong> <?= htmlspecialchars(ucfirst($prop['status'])) ?></p>
                        <div class="property-actions mt-3">
                            <a href="edit_property.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <a href="delete_property.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this property?');">
                                <i class="fas fa-trash-alt me-1"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    You have not listed any properties yet. <a href="add_property.php" class="alert-link">Click here to add one.</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
