<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in agents can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];
$message = "";

// Fetch cities, property types, and owners for dropdowns
$cities = $pdo->query("SELECT id, city_name FROM cities ORDER BY city_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$types  = $pdo->query("SELECT id, type_name FROM property_types ORDER BY type_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$owners = $pdo->query("SELECT id, name FROM users WHERE role = 'owner' ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price       = trim($_POST['price']);
    $city_id     = $_POST['city_id'] ?? null;
    $type_id     = $_POST['type_id'] ?? null;
    $status      = $_POST['status'] ?? 'available';
    $owner_id    = $_POST['owner_id'] ?? null;
    $image       = null;

    $targetDir  = __DIR__ . "/../uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    // Handle main image upload
    if (!empty($_FILES['image']['name'])) {
        $imageName  = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $imageName;
        }
    }

    // Insert into properties
    $stmt = $pdo->prepare("INSERT INTO properties 
        (agent_id, owner_id, city_id, type_id, title, description, price, status, image, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");

    if ($stmt->execute([$agent_id, $owner_id, $city_id, $type_id, $title, $description, $price, $status, $image])) {
        $property_id = $pdo->lastInsertId();

        // Handle extra images upload
        if (!empty($_FILES['extra_images']['name'][0])) {
            foreach ($_FILES['extra_images']['name'] as $key => $extraImg) {
                if ($_FILES['extra_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $extraImgName = time() . "_" . basename($extraImg);
                    $extraTarget  = $targetDir . $extraImgName;

                    if (move_uploaded_file($_FILES['extra_images']['tmp_name'][$key], $extraTarget)) {
                        $stmtImg = $pdo->prepare("INSERT INTO property_images (property_id, image_name, created_at) VALUES (?, ?, NOW())");
                        $stmtImg->execute([$property_id, $extraImgName]);
                    }
                }
            }
        }

        $message = "<div class='alert alert-success'>✅ Property added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Failed to add property. Try again.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agent Dashboard - Home</title>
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

        /* Main Content */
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

        .stats-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s ease;
            height: 100%; /* Ensure all cards have the same height */
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card i {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1rem;
        }

        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .stats-card p {
            font-weight: 500;
            color: #7f8c8d;
            margin-bottom: 0;
        }
        
    </style>
</head>
<body>
<?php require_once('header.php'); ?>
<div class="container my-5">
    <div class="card shadow-lg p-4">
        <h2 class="mb-4">🏠 Add New Property</h2>
        <?= $message ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Property Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">City</label>
                <select name="city_id" class="form-control" required>
                    <option value="">-- Select City --</option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['city_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Property Type</label>
                <select name="type_id" class="form-control" required>
                    <option value="">-- Select Type --</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['type_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Owner</label>
                <select name="owner_id" class="form-control" required>
                    <option value="">-- Select Owner --</option>
                    <?php foreach ($owners as $o): ?>
                        <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="rent">Rent</option>
                    <option value="sale">Sale</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Main Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Extra Images</label>
                <input type="file" name="extra_images[]" class="form-control" multiple>
            </div>

            <button type="submit" class="btn btn-success w-100">Add Property</button>
        </form>
    </div>
</div>
</body>
</html>
