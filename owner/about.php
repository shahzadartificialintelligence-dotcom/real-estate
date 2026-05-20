<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

// Fetch owner details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'owner'");
$stmt->execute([$_SESSION['user_id']]);
$owner = $stmt->fetch();

if (!$owner) {
    echo "Owner not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About - Owner Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>About Page</h1>

    <nav>
        <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="about.php">ℹ️ About</a></li>
            <li><a href="properties.php">🏘️ Properties</a></li>
            <li><a href="contact.php">📞 Contact</a></li>
            <li><a href="profile.php">👤 My Profile</a></li>
            <li><a href="change_password.php">🔑 Change Password</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </nav>

    <section>
        <h2>About <?= htmlspecialchars($owner['name']) ?></h2>
        <p>
            Welcome to your real estate owner dashboard.  
            Here you can manage your properties, check enquiries from potential buyers or tenants,  
            and maintain your profile information.
        </p>
        <p>
            This system connects property owners with agents and users, making property management easier and faster.
        </p>
    </section>
</body>
</html>
