<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../functions/functions.php');

// Only allow logged-in admins
if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = getUserById($_SESSION['user_id']);
if ($user['role'] !== 'admin') {
    die("Access denied. Admins only.");
}

/* ----------------------------
    Add City
-----------------------------*/
if (isset($_POST['add'])) {
    $city_name = sanitize($_POST['city_name']);
    $state_id  = (int)($_POST['state_id'] ?? 0);

    if ($city_name !== '' && $state_id > 0) {
        $stmt = $pdo->prepare("INSERT INTO cities (state_id, city_name, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$state_id, $city_name]);
        $success = "City added successfully!";
    } else {
        $error = "City name and state are required.";
    }
}

/* ----------------------------
    Update City
-----------------------------*/
if (isset($_POST['update'])) {
    $id        = (int)$_POST['id'];
    $city_name = sanitize($_POST['city_name']);
    $state_id  = (int)($_POST['state_id'] ?? 0);

    if ($id > 0 && $city_name !== '' && $state_id > 0) {
        // No updated_at column, so we just update name & state
        $stmt = $pdo->prepare("UPDATE cities SET state_id = ?, city_name = ? WHERE id = ?");
        $stmt->execute([$state_id, $city_name, $id]);
        $success = "City updated successfully!";
    } else {
        $error = "City name and state are required.";
    }
}

/* ----------------------------
    Delete City
-----------------------------*/
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM cities WHERE id = ?");
        $stmt->execute([$id]);
        $success = "City deleted successfully!";
    } catch (PDOException $e) {
        $error = "Cannot delete this city because it is referenced elsewhere.";
    }
}

/* ----------------------------
    Fetch Data
-----------------------------*/
// States with their countries (for dropdowns)
$states = $pdo->query("
    SELECT s.id, s.state_name, c.country_name
    FROM states s
    JOIN countries c ON c.id = s.country_id
    ORDER BY c.country_name, s.state_name
")->fetchAll(PDO::FETCH_ASSOC);

// Cities list joined with state & country for display
$cities = $pdo->query("
    SELECT ci.id, ci.city_name, ci.created_at,
           s.id AS state_id, s.state_name,
           c.country_name
    FROM cities ci
    JOIN states s ON s.id = ci.state_id
    JOIN countries c ON c.id = s.country_id
    ORDER BY c.country_name, s.state_name, ci.city_name
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Cities</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
    
        /* Main Content */
        .cities-container {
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

        .form-control, .form-select, .btn {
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
<div class="container-fluid cities-container">
    <h1 class="section-title">Manage Cities</h1>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Add City Form -->
    <div class="form-card mb-5">
        <h2 class="h4 mb-4">Add New City</h2>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="city_name" class="form-label">City Name</label>
                    <input type="text" name="city_name" id="city_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="state_id" class="form-label">State</label>
                    <select name="state_id" id="state_id" class="form-select" required>
                        <option value="">-- Select State --</option>
                        <?php foreach ($states as $s): ?>
                            <option value="<?= $s['id'] ?>">
                                <?= sanitize($s['country_name']) ?> → <?= sanitize($s['state_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" name="add" class="btn btn-primary w-50"><i class="fas fa-plus-circle me-2"></i>Add City</button>
            </div>
        </form>
    </div>

    <!-- List of Cities -->
    <div class="table-container table-responsive">
        <h2 class="section-title">Cities List</h2>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Country</th>
                    <th>Created</th>
                    <th style="min-width: 260px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($cities): ?>
                <?php foreach ($cities as $i => $city): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= sanitize($city['city_name']) ?></td>
                        <td><?= sanitize($city['state_name']) ?></td>
                        <td><?= sanitize($city['country_name']) ?></td>
                        <td><?= $city['created_at'] ?></td>
                        <td>
                            <!-- Inline Update -->
                            <form method="POST" class="d-flex gap-2 flex-wrap">
                                <input type="hidden" name="id" value="<?= $city['id'] ?>">
                                <input type="text" name="city_name" value="<?= sanitize($city['city_name']) ?>" required class="form-control" style="max-width: 180px;">
                                <select name="state_id" required class="form-select" style="max-width: 260px;">
                                    <?php foreach ($states as $s): ?>
                                        <option value="<?= $s['id'] ?>" <?= ($s['id'] == $city['state_id']) ? 'selected' : '' ?>>
                                            <?= sanitize($s['country_name']) ?> → <?= sanitize($s['state_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update" class="btn btn-sm btn-success"><i class="fas fa-sync-alt me-1"></i>Update</button>
                                <a href="?delete=<?= $city['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this city?')"><i class="fas fa-trash-alt me-1"></i>Delete</a>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No cities found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
