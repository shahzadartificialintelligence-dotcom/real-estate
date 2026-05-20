<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// ✅ Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$property_id = $_GET['id'] ?? null;
if (!$property_id) {
    die("Invalid request");
}

// ✅ Fetch single property details including owner + agent info
$stmt = $pdo->prepare("
    SELECT p.*, 
           u.name AS owner_name, u.role AS owner_role, u.phone AS owner_phone, u.email AS owner_email, u.address AS owner_address,
           a.name AS agent_name, a.role AS agent_role, a.phone AS agent_phone, a.email AS agent_email, a.address AS agent_address,
           c.city_name,
           pt.type_name
    FROM properties p
    JOIN users u ON p.owner_id = u.id
    LEFT JOIN users a ON p.agent_id = a.id
    LEFT JOIN cities c ON p.city_id = c.id
    LEFT JOIN property_types pt ON p.type_id = pt.id
    WHERE p.id = ?
");
$stmt->execute([$property_id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("Property not found.");
}

// ✅ Fetch extra images
$stmt_imgs = $pdo->prepare("SELECT image_name FROM property_images WHERE property_id = ?");
$stmt_imgs->execute([$property_id]);
$extra_images = $stmt_imgs->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - <?= htmlspecialchars($property['title']) ?> Details</title>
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
        
        .property-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border: none;
        }
        
        .property-card .card-body {
            padding: 2rem;
        }

        .property-card img {
            height: 350px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .property-card img:hover {
            transform: scale(1.02);
        }

        .extra-images img {
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: transform 0.3s;
        }

        .extra-images img:hover {
            transform: scale(1.05);
        }

        .modal img {
            width: 100%;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<?php require_once('header.php');?> 

<div class="container my-5">
    <div class="card property-card">
        <!-- ✅ Main image clickable -->
        <img src="../uploads/<?= htmlspecialchars($property['image'] ?? 'default.jpg') ?>" 
             class="card-img-top" 
             alt="Main Property Image"
             data-bs-toggle="modal" 
             data-bs-target="#imageModal" 
             data-img="../uploads/<?= htmlspecialchars($property['image'] ?? 'default.jpg') ?>">

        <div class="card-body">
            <h3 class="card-title"><?= htmlspecialchars($property['title']) ?></h3>
            <p><i class="fas fa-tag me-1"></i><strong>Type:</strong> <?= htmlspecialchars($property['type_name'] ?? 'N/A') ?></p>
            <p><i class="fas fa-map-marker-alt me-1"></i><strong>City:</strong> <?= htmlspecialchars($property['city_name'] ?? 'N/A') ?></p>
            <p><i class="fas fa-dollar-sign me-1"></i><strong>Price:</strong> $<?= number_format($property['price']) ?></p>
            <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($property['description'])) ?></p>
            <p><i class="fas fa-calendar-alt me-1"></i><strong>Created At:</strong> <?= htmlspecialchars($property['created_at']) ?></p>
            <p><i class="fas fa-edit me-1"></i><strong>Updated At:</strong> <?= htmlspecialchars($property['updated_at']) ?></p>

            <?php if (!empty($extra_images)): ?>
                <hr>
                <h5>Extra Images</h5>
                <div class="extra-images d-flex flex-wrap">
                    <?php foreach ($extra_images as $img): ?>
                        <img src="../uploads/<?= htmlspecialchars($img['image_name']) ?>" 
                             alt="Extra Property Image"
                             data-bs-toggle="modal" 
                             data-bs-target="#imageModal" 
                             data-img="../uploads/<?= htmlspecialchars($img['image_name']) ?>">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <hr>
            <h5>Owner Information</h5>
            <p><i class="fas fa-user"></i> <?= htmlspecialchars($property['owner_name']) ?> (<?= htmlspecialchars($property['owner_role']) ?>)</p>
            <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($property['owner_email']) ?></p>
            <p><i class="fas fa-phone"></i> <?= htmlspecialchars($property['owner_phone']) ?></p>
            <p><i class="fas fa-map"></i> <?= htmlspecialchars($property['owner_address']) ?></p>

            <?php if (!empty($property['agent_name'])): ?>
                <hr>
                <h5>Agent Information</h5>
                <p><i class="fas fa-user-tie"></i> <?= htmlspecialchars($property['agent_name']) ?> (<?= htmlspecialchars($property['agent_role']) ?>)</p>
                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($property['agent_email']) ?></p>
                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($property['agent_phone']) ?></p>
                <p><i class="fas fa-map"></i> <?= htmlspecialchars($property['agent_address']) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0 shadow-none">
      <div class="modal-body text-center">
        <img id="modalImage" src="" alt="Full Image">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ✅ Works for both main + extra images
document.querySelectorAll('[data-bs-target="#imageModal"]').forEach(img => {
    img.addEventListener('click', function() {
        document.getElementById('modalImage').src = this.getAttribute('data-img');
    });
});
</script>
</body>
</html>
