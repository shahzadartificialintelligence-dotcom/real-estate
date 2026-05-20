<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];
$message = "";

// Fetch current details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$owner_id]);
$owner = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$owner) {
    echo "⚠️ Owner profile not found.";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']); // ✅ matches form field
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!empty($full_name) && !empty($phone) && !empty($address)) {
        $updateStmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        if ($updateStmt->execute([$full_name, $phone, $address, $owner_id])) {
            $message = "✅ Profile updated successfully!";
            // Refresh details
            $stmt->execute([$owner_id]);
            $owner = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $message = "❌ Failed to update profile. Try again.";
        }
    } else {
        $message = "⚠️ All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Owner Dashboard</title>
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
            margin-top: 3rem;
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
                    <h2><i class="fas fa-edit me-2"></i>Edit Profile</h2>
                </div>
                <?php if (!empty($message)) : ?>
                    <div class="alert alert-<?= strpos($message, '✅') !== false ? 'success' : 'danger' ?> mb-4" role="alert">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="full_name" class="form-label"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" class="form-control" name="full_name" id="full_name" value="<?= htmlspecialchars($owner['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label"><i class="fas fa-phone"></i> Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone" value="<?= htmlspecialchars($owner['phone']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="address" class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
                        <textarea class="form-control" name="address" id="address" rows="3" required><?= htmlspecialchars($owner['address']) ?></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
