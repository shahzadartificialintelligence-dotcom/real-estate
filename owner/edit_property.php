<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$property_id = $_GET['id'] ?? null;
$owner_id = $_SESSION['user_id'];
$error = "";
$success = "";

if (!$property_id) {
    die("❌ Property not found.");
}

// ✅ Fetch property
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id=:id AND owner_id=:owner_id");
$stmt->execute([':id'=>$property_id, ':owner_id'=>$owner_id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("❌ Property not found or access denied.");
}

// ✅ Fetch property types
$stmt_types = $pdo->prepare("SELECT id, type_name FROM property_types");
$stmt_types->execute();
$types = $stmt_types->fetchAll(PDO::FETCH_ASSOC);

// ✅ Fetch cities
$stmt_cities = $pdo->prepare("SELECT id, city_name FROM cities");
$stmt_cities->execute();
$cities = $stmt_cities->fetchAll(PDO::FETCH_ASSOC);

// ✅ Fetch agents dynamically
$stmt_agents = $pdo->prepare("SELECT id, name, email FROM users WHERE role = 'agent'");
$stmt_agents->execute();
$agents = $stmt_agents->fetchAll(PDO::FETCH_ASSOC);

// ✅ Fetch extra images
$stmt_imgs = $pdo->prepare("SELECT * FROM property_images WHERE property_id = :pid");
$stmt_imgs->execute([':pid' => $property_id]);
$extra_images = $stmt_imgs->fetchAll(PDO::FETCH_ASSOC);

// ✅ Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $status = $_POST['status'];
    $city_id = $_POST['city_id'];
    $agent_id = !empty($_POST['agent_id']) ? $_POST['agent_id'] : null; // ✅ allow null
    $type_id = $_POST['type_id'];

    // Handle main image
    $main_image = $property['image'];
    if (!empty($_FILES['main_image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {
            $new_name = uniqid('main_', true) . "." . $ext;
            $upload_path = __DIR__ . "/../uploads/" . $new_name;
            if (move_uploaded_file($_FILES['main_image']['tmp_name'], $upload_path)) {
                $main_image = $new_name;
            }
        }
    }

    try {
        // ✅ Update property
        $sql = "UPDATE properties 
                SET title=:title, description=:description, price=:price, type_id=:type_id,
                    status=:status, city_id=:city_id, agent_id=:agent_id, image=:image, updated_at=NOW()
                WHERE id=:id AND owner_id=:owner_id";
        $stmt_update = $pdo->prepare($sql);
        $stmt_update->execute([
            ':title'=>$title, ':description'=>$description, ':price'=>$price, ':type_id'=>$type_id,
            ':status'=>$status, ':city_id'=>$city_id, 
            ':agent_id'=>$agent_id, // ✅ now nullable
            ':image'=>$main_image, ':id'=>$property_id, ':owner_id'=>$owner_id
        ]);

        // ✅ Handle extra images upload
        if (!empty($_FILES['extra_images']['name'][0])) {
            foreach ($_FILES['extra_images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['extra_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['extra_images']['name'][$key], PATHINFO_EXTENSION));
                    $allowed = ['jpg','jpeg','png','gif'];
                    if (in_array($ext, $allowed)) {
                        $new_name = uniqid('img_', true) . "." . $ext;
                        $upload_path = __DIR__ . "/../uploads/" . $new_name;
                        if (move_uploaded_file($tmp_name, $upload_path)) {
                            $stmt_img = $pdo->prepare("INSERT INTO property_images (property_id, image_name) VALUES (:pid, :img)");
                            $stmt_img->execute([':pid'=>$property_id, ':img'=>$new_name]);
                        }
                    }
                }
            }
        }

        // ✅ Handle delete selected extra images (only from DB, not uploads)
        if (!empty($_POST['delete_images'])) {
            foreach ($_POST['delete_images'] as $img_id) {
                $stmt_rm = $pdo->prepare("DELETE FROM property_images WHERE id=:id AND property_id=:pid");
                $stmt_rm->execute([':id'=>$img_id, ':pid'=>$property_id]);
            }
        }

        header("Location: edit_property.php?id={$property_id}&success=1");
        exit();

    } catch (Exception $e) {
        $error = "❌ Error updating property: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f0f2f5;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        .form-control {
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            border-color: #0d6efd;
        }
        .btn-primary {
            border-radius: 0.5rem;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
        }
        .property-image {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
        }
        .extra-images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
        .image-container {
            position: relative;
        }
        .image-container img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 0.5rem;
        }
        .image-container .delete-checkbox {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <?php require_once('header.php'); ?>
    <div class="container py-5">
        <div class="card p-4 p-md-5">
            <h2 class="card-title text-center mb-4 fw-bold">Edit Property</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success" role="alert">✅ Property updated successfully!</div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-bold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($property['title']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label fw-bold">Price</label>
                        <input type="number" name="price" id="price" class="form-control" value="<?= htmlspecialchars($property['price']) ?>" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5" required><?= htmlspecialchars($property['description']) ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Main Image</label>
                    <div class="text-center mb-3">
                        <?php if ($property['image']): ?>
                            <img src="../uploads/<?= htmlspecialchars($property['image']) ?>" alt="Main Property Image" class="property-image img-fluid" style="max-width: 300px;">
                        <?php endif; ?>
                    </div>
                    <input type="file" name="main_image" class="form-control">
                </div>
                
                <div class="mb-4">
                    <h4 class="fw-bold mb-3">Extra Images</h4>
                    <?php if (!empty($extra_images)): ?>
                        <div class="extra-images-grid mb-3">
                            <?php foreach ($extra_images as $img): ?>
                                <div class="image-container">
                                    <img src="../uploads/<?= htmlspecialchars($img['image_name']) ?>" alt="Extra Property Image">
                                    <div class="delete-checkbox">
                                        <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>" class="form-check-input">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No extra images found.</p>
                    <?php endif; ?>
                    
                    <label for="extra_images" class="form-label">Add More Images</label>
                    <input type="file" name="extra_images[]" id="extra_images" class="form-control" multiple>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-bold">Status</label>
                       <select name="status" id="status" class="form-select" required>
    <option value="rent" <?= $property['status'] === 'rent' ? 'selected' : '' ?>>Rent</option>
    <option value="sale" <?= $property['status'] === 'sale' ? 'selected' : '' ?>>Sale</option>
    <option value="sold" <?= $property['status'] === 'sold' ? 'selected' : '' ?>>Sold</option>
</select>
                    </div>
                    <div class="col-md-6">
                       <label for="city_id" class="form-label">City</label>
<select name="city_id" id="city_id" class="form-select" required>
    <option value="">-- Select City --</option>
    <?php foreach ($cities as $city): ?>
        <option value="<?= $city['id'] ?>" <?= $property['city_id'] == $city['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($city['city_name']) ?>
        </option>
    <?php endforeach; ?>
</select>

                    </div>
                    <div class="col-md-6">
                        <label for="agent_id" class="form-label fw-bold">Agent</label>
                       <select name="agent_id" id="agent_id" class="form-select">
    <option value="">-- No Agent --</option>
    <?php foreach ($agents as $agent): ?>
        <option value="<?= $agent['id'] ?>" <?= $property['agent_id'] == $agent['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($agent['username'] ?? $agent['email']) ?>
        </option>
    <?php endforeach; ?>
</select>

                    </div>
                    <div class="col-md-6">
                     <label for="type_id" class="form-label">Property Type</label>
<select name="type_id" id="type_id" class="form-select" required>
    <option value="">-- Select Type --</option>
    <?php foreach ($types as $type): ?>
        <option value="<?= $type['id'] ?>" <?= $property['type_id'] == $type['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($type['type_name']) ?>
        </option>
    <?php endforeach; ?>
</select>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Update Property</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
