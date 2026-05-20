<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in user with "user" role can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

// Get type filter if provided
$typeFilter = $_GET['type_id'] ?? null;

// Fetch available properties with optional type filter
$sql = "
    SELECT p.id, p.title, p.description, p.price, p.image,
           u.name AS owner_name, u.role AS owner_role,
           c.city_name,
           pt.type_name,
           p.status
    FROM properties p
    JOIN users u ON p.owner_id = u.id
    LEFT JOIN cities c ON p.city_id = c.id
    LEFT JOIN property_types pt ON p.type_id = pt.id
    WHERE p.status IN ('rent','sale')
";

$params = [];
if ($typeFilter) {
    $sql .= " AND p.type_id = :type_id";
    $params[':type_id'] = $typeFilter;
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all property types for filter buttons
$typeStmt = $pdo->query("SELECT id, type_name FROM property_types ORDER BY type_name ASC");
$types = $typeStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Properties - User Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        .container { margin-top: 3rem; margin-bottom: 3rem; }
        h2 { font-weight: 600; color: #2c3e50; margin-bottom: 2rem; text-align: center; }
        .property-card {
            background: #fff; border-radius: 15px; 
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem; transition: transform 0.4s ease, box-shadow 0.4s ease;
            overflow: hidden;
        }
        .property-card:hover { transform: translateY(-10px) scale(1.03); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .property-card img { height: 200px; object-fit: cover; }
        .property-card h5 { font-weight: 600; color: #34495e; }
        .btn-primary { background-color: #1abc9c; border: none; }
        .btn-primary:hover { background-color: #16a085; }
        .filter-buttons { text-align: center; margin-bottom: 2rem; }
        .filter-buttons a { margin: 0.3rem; }
    </style>
</head>
<body>
<?php require_once('header.php');?> 

<div class="container my-5">
    <h2>🏘️ Available Properties</h2>

    <!-- Filter Buttons -->
    <div class="filter-buttons">
        <a href="properties.php" class="btn btn-outline-secondary <?= !$typeFilter ? 'active' : '' ?>">All</a>
        <?php foreach ($types as $t): ?>
            <a href="properties.php?type_id=<?= $t['id'] ?>" 
               class="btn btn-outline-secondary <?= $typeFilter == $t['id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($t['type_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="row mt-4">
        <?php if ($properties): ?>
            <?php foreach ($properties as $prop): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card property-card">
                        <img src="../uploads/<?= htmlspecialchars($prop['image'] ?? 'default.jpg') ?>" class="card-img-top" alt="Property">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($prop['title']) ?></h5>
                            <p class="text-muted mb-1"><i class="fas fa-tag me-1"></i><strong>Type:</strong> <?= htmlspecialchars($prop['type_name'] ?? 'N/A') ?></p>
                            <p class="text-muted mb-1"><i class="fas fa-user me-1"></i><strong>Posted By:</strong> <?= htmlspecialchars($prop['owner_name']) ?> (<?= htmlspecialchars($prop['owner_role']) ?>)</p>
                            <p class="text-muted mb-1"><i class="fas fa-map-marker-alt me-1"></i><strong>City:</strong> <?= htmlspecialchars($prop['city_name'] ?? 'N/A') ?></p>
                            <p><i class="fas fa-dollar-sign me-1"></i><strong>Price:</strong> $<?= number_format($prop['price']) ?></p>
                            <p><?= nl2br(htmlspecialchars(substr($prop['description'],0,80))) ?>...</p>
                            <a href="view_detail.php?id=<?= $prop['id'] ?>" class="btn btn-primary btn-sm">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No properties available.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
