<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../functions/functions.php');

// Protect page: only admin
if(!isLoggedIn()){
    redirect('/login.php');
}

$user = getUserById($_SESSION['user_id']);
if($user['role'] !== 'admin'){
    die("Access denied. Admins only.");
}

// Handle Add Property Type
if(isset($_POST['add'])){
    $type_name = sanitize($_POST['type_name']);

    if(!empty($type_name)){
        $stmt = $pdo->prepare("INSERT INTO property_types (type_name, created_at) VALUES (?, NOW())");
        $stmt->execute([$type_name]);
        $success = "Property type added successfully!";
    } else {
        $error = "Type name is required!";
    }
}

// Handle Delete Property Type
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM property_types WHERE id=?")->execute([$id]);
    $success = "Property type deleted successfully!";
}

// Handle Update Property Type
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $type_name = sanitize($_POST['type_name']);

    if(!empty($type_name)){
        $stmt = $pdo->prepare("UPDATE property_types SET type_name=? WHERE id=?");
        $stmt->execute([$type_name, $id]);
        $success = "Property type updated successfully!";
    } else {
        $error = "Type name is required!";
    }
}

// Fetch all property types
$property_types = getAll("property_types");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Property Types</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Main Content */
        .property-types-container {
            padding: 2rem;
        }

        .section-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control, .btn {
            border-radius: 8px;
        }
        
        .btn-primary {
            background-color: #1abc9c;
            border-color: #1abc9c;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background-color: #16a085;
            border-color: #16a085;
        }
        
        .btn-danger, .btn-success {
            font-weight: 600;
            border-radius: 8px;
        }

        /* Table Design */
        .table-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }
        
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: rgba(0,0,0,0.02);
        }

        .table thead {
            background-color: #34495e;
            color: #fff;
        }
        
        .table th {
            font-weight: 600;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .action-link {
            color: #c0392b;
            font-weight: 600;
            text-decoration: none;
        }
        
        .action-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php require_once('header.php');?>

<!-- Main Content -->
<div class="container-fluid property-types-container">
    <h1 class="section-title">Manage Property Types</h1>

    <?php if(isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif(isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Add Property Type Form -->
    <div class="form-card mb-5">
        <h2 class="h4 mb-4">Add New Property Type</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="type_name" class="form-label">Type Name</label>
                <input type="text" name="type_name" id="type_name" class="form-control" required>
            </div>
            <div class="text-center">
                <button type="submit" name="add" class="btn btn-primary w-50"><i class="fas fa-plus-circle me-2"></i>Add Type</button>
            </div>
        </form>
    </div>

    <!-- List Property Types -->
    <div class="table-container table-responsive">
        <h2 class="section-title">Property Types List</h2>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Type Name</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($property_types as $index => $type): ?>
                    <tr>
                        <td><?= $index+1 ?></td>
                        <td><?= sanitize($type['type_name']) ?></td>
                        <td><?= $type['created_at'] ?></td>
                        <td>
                            <!-- Edit Form -->
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?= $type['id'] ?>">
                                <input type="text" name="type_name" class="form-control d-inline-block w-auto" value="<?= sanitize($type['type_name']) ?>" required>
                                <button type="submit" name="update" class="btn btn-sm btn-success mt-2 mt-md-0"><i class="fas fa-sync-alt me-1"></i>Update</button>
                            </form>
                            <a href="?delete=<?= $type['id'] ?>" class="btn btn-sm btn-danger mt-2 mt-md-0" onclick="return confirm('Are you sure you want to delete this type?')"><i class="fas fa-trash-alt me-1"></i>Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($property_types)): ?>
                    <tr><td colspan="4" class="text-center">No property types found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
