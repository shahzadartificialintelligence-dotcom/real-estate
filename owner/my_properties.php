<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = $error = "";

// Handle property deletion
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {
    $property_id = $_POST['delete_id'];
    try {
        // First, get the image path to delete the file
        $stmt_img = $pdo->prepare("SELECT image FROM properties WHERE id = ? AND owner_id = ?");
        $stmt_img->execute([$property_id, $user_id]);
        $property_img = $stmt_img->fetch(PDO::FETCH_ASSOC);

        if ($property_img && $property_img['image']) {
            $image_path = __DIR__ . "/../uploads/" . $property_img['image'];
            if (file_exists($image_path)) {
                unlink($image_path); // Delete the image file
            }
        }

        // Now, delete the property record from the database
        $stmt_del = $pdo->prepare("DELETE FROM properties WHERE id = ? AND owner_id = ?");
        $stmt_del->execute([$property_id, $user_id]);
        $success = "✅ Property deleted successfully!";
    } catch (Exception $e) {
        $error = "❌ Error deleting property: " . $e->getMessage();
    }
}

// Fetch all properties for the logged-in owner with city and type names
$stmt = $pdo->prepare("
    SELECT p.*, c.city_name, t.type_name
    FROM properties p
    LEFT JOIN cities c ON p.city_id = c.id
    LEFT JOIN property_types t ON p.type_id = t.id
    WHERE p.owner_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$user_id]);
$my_properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Properties - Owner Panel</title>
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
        
        /* Property Card */
        .property-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
            overflow: hidden;
        }

        .property-card:hover {
            transform: translateY(-5px);
        }

        .property-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .property-card .card-body {
            padding: 1.5rem;
        }

        .property-card h5 {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.25rem;
        }

        .property-card .price {
            font-size: 1.5rem;
            color: #3498db;
            font-weight: 700;
        }

        .property-details .list-inline-item {
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .property-actions {
            border-top: 1px solid #eee;
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .btn-action {
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>
<?php require_once('header.php'); ?>
<!-- Main Content -->
<div class="container mt-5">
    <h2 class="text-center mb-4"><i class="fas fa-list me-2"></i>My Properties</h2>
    <?php if ($success): ?>
        <div class="alert alert-success mb-4 text-center" role="alert">
            <?= $success ?>
        </div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger mb-4 text-center" role="alert">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if (count($my_properties) > 0): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($my_properties as $property): ?>
                <div class="col">
                    <div class="card property-card h-100">
                        <img src="../uploads/<?= htmlspecialchars($property['image']) ?>" class="card-img-top property-image" alt="Property Image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($property['title']) ?></h5>
                            <p class="card-text text-muted mb-2">
                                <?= htmlspecialchars($property['city_name']) ?> - <?= htmlspecialchars($property['type_name']) ?>
                            </p>
                            <p class="price mb-3">$<?= number_format($property['price']) ?></p>
                            <ul class="list-inline property-details mb-3">
                                <li class="list-inline-item text-capitalize"><i class="fas fa-tag me-1"></i> <?= htmlspecialchars($property['status']) ?></li>
                            </ul>
                            <p class="card-text flex-grow-1"><?= htmlspecialchars(substr($property['description'], 0, 100)) ?>...</p>
                            <div class="row g-2 property-actions">
                                <div class="col-6">
                                    <a href="edit_property.php?id=<?= htmlspecialchars($property['id']) ?>" class="btn btn-primary btn-action"><i class="fas fa-edit me-1"></i>Edit</a>
                                </div>
                   <div class="col-6">
    <form method="post" action="delete_property.php" 
          onsubmit="return confirm('Are you sure you want to delete this property?');">
        <input type="hidden" name="delete_id" value="<?= htmlspecialchars($property['id']) ?>">
        <button type="submit" class="btn btn-danger btn-action">
            <i class="fas fa-trash-alt me-1"></i> Delete
        </button>
    </form>
</div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            <p>You have not listed any properties yet. <a href="add_property.php">Add a new property now!</a></p>
        </div>
    <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
