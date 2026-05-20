<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$success = $error = "";

// Fetch property types
$types_stmt = $pdo->query("SELECT id, type_name FROM property_types ORDER BY type_name ASC");
$property_types = $types_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch cities
$cities_stmt = $pdo->query("SELECT id, city_name FROM cities ORDER BY city_name ASC");
$cities = $cities_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch agents
$agents_stmt = $pdo->prepare("SELECT id, name FROM users WHERE role = 'agent' ORDER BY name ASC");
$agents_stmt->execute();
$agents = $agents_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $status      = trim($_POST['status'] ?? '');
    $city_id     = (int)($_POST['city_id'] ?? 0);
    $type_id     = (int)($_POST['type_id'] ?? 0);
    $agent_id    = isset($_POST['agent_id']) && $_POST['agent_id'] !== '' ? (int)$_POST['agent_id'] : null;

    if ($title === '' || $description === '' || !$price || !$city_id || !$type_id || $status === '') {
        $error = "⚠️ Please fill all required fields.";
    }

    $main_image = null;
    $extra_images = [];

    if (!$error) {
        // ✅ Upload main image
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array($ext, $allowed)) {
                $error = "❌ Invalid file type for main image.";
            } else {
                $main_image = uniqid('main_', true) . '.' . $ext;
                $upload_path = __DIR__ . "/../uploads/" . $main_image;
                move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
            }
        } else {
            $error = "⚠️ Please upload a main property image.";
        }

        // ✅ Upload extra images (to array)
        if (isset($_FILES['extra_images']) && count($_FILES['extra_images']['name']) > 0) {
            foreach ($_FILES['extra_images']['name'] as $key => $filename) {
                if ($_FILES['extra_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                        $unique_name = uniqid('extra_', true) . '.' . $ext;
                        $upload_path = __DIR__ . "/../uploads/" . $unique_name;
                        if (move_uploaded_file($_FILES['extra_images']['tmp_name'][$key], $upload_path)) {
                            $extra_images[] = $unique_name;
                        }
                    }
                }
            }
        }
    }

    if (!$error) {
        try {
            // Insert property first
            $sql = "INSERT INTO properties 
                (`owner_id`, `agent_id`, `city_id`, `type_id`, `title`, `description`, `price`, `status`, `image`, `created_at`)
                VALUES
                (:owner_id, :agent_id, :city_id, :type_id, :title, :description, :price, :status, :image, NOW())";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':owner_id', $user_id, PDO::PARAM_INT);
            $stmt->bindValue(':agent_id', $agent_id ?? null, $agent_id ? PDO::PARAM_INT : PDO::PARAM_NULL);
            $stmt->bindValue(':city_id', $city_id, PDO::PARAM_INT);
            $stmt->bindValue(':type_id', $type_id, PDO::PARAM_INT);
            $stmt->bindValue(':title', $title, PDO::PARAM_STR);
            $stmt->bindValue(':description', $description, PDO::PARAM_STR);
            $stmt->bindValue(':price', $price);
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
            $stmt->bindValue(':image', $main_image, PDO::PARAM_STR);
            $stmt->execute();

            $property_id = $pdo->lastInsertId();

            // ✅ Insert extra images into property_images table
            if (!empty($extra_images)) {
                $stmtImg = $pdo->prepare("INSERT INTO property_images (property_id, image_name) VALUES (?, ?)");
                foreach ($extra_images as $img) {
                    $stmtImg->execute([$property_id, $img]);
                }
            }

            $success = "✅ Property added successfully!";
        } catch (Exception $e) {
            $error = "❌ Error adding property: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Property - Owner Panel</title>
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
        
        /* Form Card */
        .form-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 1rem;
        }

        .form-header h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
        }
        
        .btn-primary {
            background-color: #1abc9c;
            border-color: #1abc9c;
            font-weight: 600;
            border-radius: 8px;
            padding: 12px 20px;
            transition: background-color 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #16a085;
            border-color: #16a085;
        }
    </style>
</head>
<body>
    <?php require_once('header.php'); ?>
<!-- Main Form Content -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-header">
                    <h2><i class="fas fa-plus-circle me-2"></i>Add New Property</h2>
                </div>
                <?php if ($success): ?>
                    <div class="alert alert-success mb-4" role="alert">
                        <?= $success ?>
                    </div>
                <?php elseif ($error): ?>
                    <div class="alert alert-danger mb-4" role="alert">
                        <?= $error ?>
                    </div>
                <?php endif; ?>
             <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="title" class="form-label"><i class="fas fa-heading"></i> Property Title</label>
        <input type="text" class="form-control" name="title" id="title" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label"><i class="fas fa-file-alt"></i> Description</label>
        <textarea class="form-control" name="description" id="description" rows="5" required></textarea>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label for="price" class="form-label"><i class="fas fa-dollar-sign"></i> Price</label>
            <input type="number" class="form-control" name="price" id="price" required>
        </div>
        <div class="col-md-6">
            <label for="status" class="form-label"><i class="fas fa-tags"></i> Status</label>
            <select class="form-select" name="status" id="status" required>
                <option value="rent">For Rent</option>
                <option value="sale">For Sale</option>
            </select>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label for="city_id" class="form-label"><i class="fas fa-city"></i> City</label>
            <select class="form-select" name="city_id" id="city_id" required>
                <option value="">-- Select City --</option>
                <?php foreach($cities as $city): ?>
                    <option value="<?= $city['id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="type_id" class="form-label"><i class="fas fa-home"></i> Property Type</label>
            <select class="form-select" name="type_id" id="type_id" required>
                <option value="">-- Select Type --</option>
                <?php foreach($property_types as $type): ?>
                    <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['type_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
    <label for="agent_id" class="form-label"><i class="fas fa-user-tie"></i> Assign Agent (Optional)</label>
    <select class="form-select" name="agent_id" id="agent_id">
        <option value="">-- No Agent Assigned --</option>
        <?php foreach($agents as $agent): ?>
            <option value="<?= $agent['id'] ?>"><?= htmlspecialchars($agent['name']) ?></option>
        <?php endforeach; ?>
    </select>
</div>
    </div>
<div class="mb-4">
    <label for="image" class="form-label"><i class="fas fa-image"></i> Main Property Image</label>
    <input type="file" class="form-control" name="image" id="image" accept="image/*" required>
</div>

<div class="mb-4">
    <label for="extra_images">Extra Images</label>
<input type="file" name="extra_images[]" id="extra_images" multiple class="form-control">
</div>


    <div class="d-grid">
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Property</button>
    </div>
</form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
