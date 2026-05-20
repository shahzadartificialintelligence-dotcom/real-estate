<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../functions/functions.php');

// Only allow logged-in admins
if(!isLoggedIn()){
    redirect('/login.php');
}

$user = getUserById($_SESSION['user_id']);
if($user['role'] !== 'admin'){
    die("Access denied. Admins only.");
}

// Add Country
if(isset($_POST['add'])){
    $country_name = sanitize($_POST['country_name']);

    if(!empty($country_name)){
        $stmt = $pdo->prepare("INSERT INTO countries (country_name, created_at) VALUES (?, NOW())");
        $stmt->execute([$country_name]);
        $success = "Country added successfully!";
    } else {
        $error = "Country name is required!";
    }
}

// Update Country
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $country_name = sanitize($_POST['country_name']);

    if(!empty($country_name)){
        $stmt = $pdo->prepare("UPDATE countries SET country_name=? WHERE id=?");
        $stmt->execute([$country_name, $id]);
        $success = "Country updated successfully!";
    } else {
        $error = "Country name is required!";
    }
}

// Delete Country
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM countries WHERE id=?")->execute([$id]);
    $success = "Country deleted successfully!";
}

// Fetch all countries
$countries = getAll("countries");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Countries</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>

        /* Main Content */
        .countries-container {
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
<div class="container-fluid countries-container">
    <h1 class="section-title">Manage Countries</h1>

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

    <!-- Add Country Form -->
    <div class="form-card mb-5">
        <h2 class="h4 mb-4">Add New Country</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="country_name" class="form-label">Country Name</label>
                <input type="text" name="country_name" id="country_name" class="form-control" required>
            </div>
            <div class="text-center">
                <button type="submit" name="add" class="btn btn-primary w-50"><i class="fas fa-plus-circle me-2"></i>Add Country</button>
            </div>
        </form>
    </div>

    <!-- List of Countries -->
    <div class="table-container table-responsive">
        <h2 class="section-title">Countries List</h2>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Country Name</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($countries as $index => $c): ?>
                    <tr>
                        <td><?= $index+1 ?></td>
                        <td><?= sanitize($c['country_name']) ?></td>
                        <td><?= $c['created_at'] ?></td>
                        <td>
                            <!-- Inline Edit -->
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <input type="text" name="country_name" class="form-control d-inline-block w-auto" value="<?= sanitize($c['country_name']) ?>" required>
                                <button type="submit" name="update" class="btn btn-sm btn-success mt-2 mt-md-0"><i class="fas fa-sync-alt me-1"></i>Update</button>
                            </form>
                            <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger mt-2 mt-md-0" onclick="return confirm('Are you sure you want to delete this country?')"><i class="fas fa-trash-alt me-1"></i>Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($countries)): ?>
                    <tr><td colspan="4" class="text-center">No countries found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
