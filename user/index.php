<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in user can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

// Fetch latest properties with owner, city, and type info (last 6)
$sql = "SELECT p.*, u.name AS owner_name, c.city_name, t.type_name
        FROM properties p
        JOIN users u ON p.owner_id = u.id
        LEFT JOIN cities c ON p.city_id = c.id
        LEFT JOIN property_types t ON p.type_id = t.id
        ORDER BY p.created_at DESC
        LIMIT 6";
$stmt = $pdo->query($sql);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once('header.php'); 
?>
<style>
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

    .property-card a {
        display: inline-block;
        margin-top: 1rem;
        padding: 10px 20px;
        background-color: #1abc9c;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }
    
    .property-card a:hover {
        background-color: #16a085;
        transform: translateY(-2px);
    }

    .property-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 1rem;
    }
</style>

<div class="container">
    <h2>✨ Latest Properties</h2>
    <div class="row mt-4">
        <?php if ($properties): ?>
            <?php foreach ($properties as $prop): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="property-card">
                        <?php if (!empty($prop['image'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($prop['image']) ?>" alt="Property Image" class="property-img">
                        <?php else: ?>
                            <img src="../assets/images/no-image.png" alt="No Image" class="property-img">
                        <?php endif; ?>
                        
                        <h3><?= htmlspecialchars($prop['title']) ?></h3>
                        <p class="text-muted"><small><strong>Owner:</strong> <?= htmlspecialchars($prop['owner_name']) ?></small></p>
                        <hr>
                        <p><strong><i class="fas fa-map-marker-alt me-1"></i>Location:</strong> <?= htmlspecialchars($prop['city_name']) ?></p>
                        <p><strong><i class="fas fa-tag me-1"></i>Type:</strong> <?= htmlspecialchars($prop['type_name']) ?></p>
                        <p><strong><i class="fas fa-dollar-sign me-1"></i>Price:</strong> $<?= number_format($prop['price']) ?></p>
                        
                        <!-- 🔗 Updated: Link to properties by type -->
                        <a href="properties.php?type_id=<?= $prop['type_id'] ?>">
                            View All <?= htmlspecialchars($prop['type_name']) ?> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    No properties available yet.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
