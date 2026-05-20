<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];
$property_id = $_GET['id'] ?? null;

if (!$property_id) {
    die("Property ID missing.");
}

// Fetch property
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND agent_id = ?");
$stmt->execute([$property_id, $agent_id]);
$prop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prop) {
    die("Property not found or you don't have access.");
}

// Fetch cities and types
$cities = $pdo->query("SELECT id, city_name FROM cities ORDER BY city_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$types  = $pdo->query("SELECT id, type_name FROM property_types ORDER BY type_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing extra images
$extra_images = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
$extra_images->execute([$property_id]);
$extra_images = $extra_images->fetchAll(PDO::FETCH_ASSOC);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Handle delete extra images
    if (isset($_POST['delete_images']) && !empty($_POST['extra_images'])) {
        $idsToDelete = $_POST['extra_images'];
        $in = str_repeat('?,', count($idsToDelete) - 1) . '?';
        $stmt = $pdo->prepare("DELETE FROM property_images WHERE id IN ($in) AND property_id=?");
        $stmt->execute(array_merge($idsToDelete, [$property_id]));
        $message = "<div class='alert alert-success'>🗑️ Selected images deleted successfully.</div>";

        // Refresh extra images
        $extra_images = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
        $extra_images->execute([$property_id]);
        $extra_images = $extra_images->fetchAll(PDO::FETCH_ASSOC);
    } 
    // Handle property update
    else {
        $title       = trim($_POST['title']);
        $description = trim($_POST['description']);
        $price       = trim($_POST['price']);
        $city_id     = $_POST['city_id'] ?? null;
        $type_id     = $_POST['type_id'] ?? null;
        $status      = $_POST['status'] ?? 'available';
        $image       = $prop['image'];

        // Handle new main image upload
        if (!empty($_FILES['image']['name'])) {
            $targetDir = __DIR__ . "/../uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            $imageName = time() . "_" . basename($_FILES['image']['name']);
            $targetFile = $targetDir . $imageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $image = $imageName;
            }
        }

        // Update property
        $stmt = $pdo->prepare("UPDATE properties SET title=?, description=?, price=?, city_id=?, type_id=?, status=?, image=?, updated_at=NOW() WHERE id=? AND agent_id=?");
        if ($stmt->execute([$title, $description, $price, $city_id, $type_id, $status, $image, $property_id, $agent_id])) {
            
            // Handle new extra images upload
            if (!empty($_FILES['extra_images']['name'][0])) {
                $targetDir = __DIR__ . "/../uploads/";
                foreach ($_FILES['extra_images']['tmp_name'] as $key => $tmp_name) {
                    if (!empty($_FILES['extra_images']['name'][$key])) {
                        $extraName = time() . "_" . basename($_FILES['extra_images']['name'][$key]);
                        $targetFile = $targetDir . $extraName;
                        if (move_uploaded_file($tmp_name, $targetFile)) {
                            $pdo->prepare("INSERT INTO property_images (property_id, image_name, created_at) VALUES (?, ?, NOW())")
                                ->execute([$property_id, $extraName]);
                        }
                    }
                }
            }

            $message = "<div class='alert alert-success'>✅ Property updated successfully!</div>";

            // refresh property + images
            $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND agent_id = ?");
            $stmt->execute([$property_id, $agent_id]);
            $prop = $stmt->fetch(PDO::FETCH_ASSOC);

            $extra_images = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
            $extra_images->execute([$property_id]);
            $extra_images = $extra_images->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $message = "<div class='alert alert-danger'>❌ Failed to update property. Try again.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Properties - Agent Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php require_once('header.php'); ?>

<div class="container my-5">
    <h2 class="mb-4">✏️ Edit Property</h2>
    <?= $message ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($prop['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($prop['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Price ($)</label>
            <input type="number" name="price" class="form-control" value="<?= $prop['price'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <select name="city_id" class="form-control" required>
                <option value="">-- Select City --</option>
                <?php foreach ($cities as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $prop['city_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['city_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Property Type</label>
            <select name="type_id" class="form-control" required>
                <option value="">-- Select Type --</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $t['id'] == $prop['type_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['type_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="available" <?= $prop['status']=='available'?'selected':'' ?>>Available</option>
                <option value="rent" <?= $prop['status']=='rent'?'selected':'' ?>>Rent</option>
                <option value="sale" <?= $prop['status']=='sale'?'selected':'' ?>>Sale</option>
            </select>
        </div>

        <!-- Main image -->
        <div class="mb-3">
            <label class="form-label">Main Image</label>
            <input type="file" name="image" class="form-control">
            <?php if ($prop['image']): ?>
                <img src="../uploads/<?= $prop['image'] ?>" class="img-fluid mt-2" style="max-height:150px;">
            <?php endif; ?>
        </div>

        <!-- Extra images upload -->
        <div class="mb-3">
            <label class="form-label">Upload Extra Images</label>
            <input type="file" name="extra_images[]" class="form-control" multiple>
        </div>

        <!-- Existing extra images -->
        <?php if ($extra_images): ?>
        <div class="mb-3">
            <label class="form-label">Existing Extra Images</label><br>
            <?php foreach ($extra_images as $img): ?>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" name="extra_images[]" value="<?= $img['id'] ?>">
                    <img src="../uploads/<?= $img['image_name'] ?>" class="img-thumbnail" style="max-height:100px;">
                </div>
            <?php endforeach; ?>
        </div>
        <button type="submit" name="delete_images" class="btn btn-danger mb-3">Delete Selected Images</button>
        <?php endif; ?>

        <div>
            <button type="submit" class="btn btn-success">Update Property</button>
            <a href="property_details.php?id=<?= $prop['id'] ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
