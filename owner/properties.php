<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

// Fetch owner properties
$stmt = $pdo->prepare("SELECT p.*, c.name AS country, s.name AS state, ci.name AS city 
                       FROM properties p
                       LEFT JOIN countries c ON p.country_id = c.id
                       LEFT JOIN states s ON p.state_id = s.id
                       LEFT JOIN cities ci ON p.city_id = ci.id
                       WHERE p.owner_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Properties - Owner Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>My Properties</h1>

    <nav>
        <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="about.php">ℹ️ About</a></li>
            <li><a href="properties.php">🏘️ Properties</a></li>
            <li><a href="add_property.php">➕ Add Property</a></li>
            <li><a href="contact.php">📞 Contact</a></li>
            <li><a href="profile.php">👤 My Profile</a></li>
            <li><a href="change_password.php">🔑 Change Password</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </nav>

    <section>
        <?php if (count($properties) > 0): ?>
            <table border="1" cellpadding="10">
                <tr>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($properties as $prop): ?>
                    <tr>
                        <td><?= htmlspecialchars($prop['title']) ?></td>
                        <td>
                            <?= htmlspecialchars($prop['city'] . ', ' . $prop['state'] . ', ' . $prop['country']) ?>
                        </td>
                        <td>$<?= number_format($prop['price'], 2) ?></td>
                        <td><?= htmlspecialchars($prop['status']) ?></td>
                        <td>
                            <a href="edit_property.php?id=<?= $prop['id'] ?>">✏️ Edit</a> | 
                            <a href="delete_property.php?id=<?= $prop['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this property?')">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No properties found. <a href="add_property.php">Add your first property</a>.</p>
        <?php endif; ?>
    </section>
</body>
</html>
