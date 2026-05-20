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

// Fetch all countries for dropdown
$stmtCountries = $pdo->query("SELECT * FROM countries ORDER BY country_name ASC");
$countries = $stmtCountries->fetchAll();

// Add State
if (isset($_POST['add_state'])) {
    $country_id = $_POST['country_id'] ?? '';
    $state_name = trim($_POST['state_name'] ?? '');

    if ($country_id && $state_name) {
        $stmt = $pdo->prepare("INSERT INTO states (country_id, state_name) VALUES (?, ?)");
        $stmt->execute([$country_id, $state_name]);
        header("Location: state.php?msg=State added successfully");
        exit();
    }
}

// Delete State
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM states WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: state.php?msg=State deleted successfully");
    exit();
}

// Fetch states with country name
$stmtStates = $pdo->query("
    SELECT s.id, s.state_name, c.country_name 
    FROM states s
    JOIN countries c ON s.country_id = c.id
    ORDER BY c.country_name, s.state_name ASC
");
$states = $stmtStates->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage States</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Main Content */
        .states-container {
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
<div class="container-fluid states-container">
    <h1 class="section-title">Manage States</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Add State Form -->
    <div class="form-card mb-5">
        <h2 class="h4 mb-4">Add New State</h2>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="country_id" class="form-label">Select Country:</label>
                    <select name="country_id" id="country_id" class="form-select" required>
                        <option value="">-- Select Country --</option>
                        <?php foreach ($countries as $country): ?>
                            <option value="<?= $country['id'] ?>"><?= htmlspecialchars($country['country_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="state_name" class="form-label">State Name:</label>
                    <input type="text" name="state_name" id="state_name" class="form-control" required>
                </div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" name="add_state" class="btn btn-primary w-50"><i class="fas fa-plus-circle me-2"></i>Add State</button>
            </div>
        </form>
    </div>

    <!-- List of States Table -->
    <div class="table-container table-responsive">
        <h2 class="section-title">List of States</h2>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Country</th>
                    <th>State</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($states as $state): ?>
                    <tr>
                        <td><?= $state['id'] ?></td>
                        <td><?= htmlspecialchars($state['country_name']) ?></td>
                        <td><?= htmlspecialchars($state['state_name']) ?></td>
                        <td>
                            <a href="?delete=<?= $state['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this state?')"><i class="fas fa-trash-alt me-1"></i>Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($states)): ?>
                    <tr><td colspan="4" class="text-center">No states found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
