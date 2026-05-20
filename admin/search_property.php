<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../functions/functions.php');

// Protect page: only allow admin
if(!isLoggedIn()){
    redirect('../login.php');
}

$user = getUserById($_SESSION['user_id']);
if($user['role'] !== 'admin'){
    die("Access denied. Admins only.");
}

// Search filters
$title = $_GET['title'] ?? '';
$location = $_GET['location'] ?? '';
$price_min = $_GET['price_min'] ?? '';
$price_max = $_GET['price_max'] ?? '';
$status = $_GET['status'] ?? '';

// Build SQL dynamically
$sql = "SELECT p.*, 
                c.city_name, s.state_name, co.country_name, 
                u_owner.name AS owner_name, 
                u_agent.name AS agent_name
        FROM properties p
        LEFT JOIN cities c ON p.city_id = c.id
        LEFT JOIN states s ON c.state_id = s.id
        LEFT JOIN countries co ON s.country_id = co.id
        LEFT JOIN users u_owner ON p.owner_id = u_owner.id AND u_owner.role = 'owner'
        LEFT JOIN users u_agent ON p.agent_id = u_agent.id AND u_agent.role = 'agent'
        WHERE 1=1";

$params = [];

if ($title) {
    $sql .= " AND p.title LIKE ?";
    $params[] = "%$title%";
}
if ($location) {
    $sql .= " AND (c.city_name LIKE ? OR s.state_name LIKE ? OR co.country_name LIKE ?)";
    $params[] = "%$location%";
    $params[] = "%$location%";
    $params[] = "%$location%";
}
if ($price_min !== '') {
    $sql .= " AND p.price >= ?";
    $params[] = $price_min;
}
if ($price_max !== '') {
    $sql .= " AND p.price <= ?";
    $params[] = $price_max;
}
if ($status) {
    $sql .= " AND p.status = ?";
    $params[] = $status;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Properties</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Main Content */
        .search-container {
            padding: 2rem;
        }

        .section-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
        }

        /* Search Form Card */
        .search-card {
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
    </style>
</head>
<body>
<?php require_once('header.php');?>
<!-- Main Content -->
<div class="container-fluid search-container">
    <div class="row">
        <div class="col-12">
            <h1 class="section-title">Search Properties</h1>

            <!-- Search Form -->
            <div class="search-card mb-5">
                <form method="get">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" id="title" placeholder="e.g., Luxury Villa" value="<?= htmlspecialchars($title) ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" id="location" placeholder="e.g., New York, USA" value="<?= htmlspecialchars($location) ?>">
                        </div>
                        <div class="col-md-2">
                            <label for="price_min" class="form-label">Min Price</label>
                            <input type="number" class="form-control" name="price_min" id="price_min" placeholder="Min" value="<?= htmlspecialchars($price_min) ?>">
                        </div>
                        <div class="col-md-2">
                            <label for="price_max" class="form-label">Max Price</label>
                            <input type="number" class="form-control" name="price_max" id="price_max" placeholder="Max" value="<?= htmlspecialchars($price_max) ?>">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">-- All --</option>
                                <option value="available" <?= $status == 'available' ? 'selected' : '' ?>>Available</option>
                                <option value="sold" <?= $status == 'sold' ? 'selected' : '' ?>>Sold</option>
                                <option value="rented" <?= $status == 'rented' ? 'selected' : '' ?>>Rented</option>
                            </select>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary w-50"><i class="fas fa-search me-2"></i>Search</button>
                        </div>
                    </div>
                </form>
            </div>

           <!-- Results Table -->
<div class="table-container table-responsive">
    <h2 class="section-title">Search Results</h2>
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Owner</th>
                <th>Agent</th>
                <th>Price</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($properties): ?>
                <?php foreach ($properties as $prop): ?>
                    <tr>
                        <td><?= $prop['id'] ?></td>
                        <td>
                            <?php if (!empty($prop['image'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($prop['image']) ?>" 
                                     alt="Property Image" 
                                     style="width:80px; height:60px; object-fit:cover; border-radius:5px;">
                            <?php else: ?>
                                <span class="text-muted">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($prop['title']) ?></td>
                        <td><?= htmlspecialchars($prop['owner_name'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($prop['agent_name'] ?? 'N/A') ?></td>
                        <td>$<?= number_format($prop['price']) ?></td>
                        <td>
                            <?= htmlspecialchars(
                                trim(
                                    ($prop['city_name'] ?? '') . ', ' .
                                    ($prop['state_name'] ?? '') . ', ' .
                                    ($prop['country_name'] ?? ''),
                                    ', '
                                )
                            ) ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $prop['status'] == 'available' ? 'success' : ($prop['status'] == 'sold' ? 'danger' : 'warning') ?>">
                                <?= ucfirst(htmlspecialchars($prop['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <a href="property_detail.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9" class="text-center">No properties found matching your criteria.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
