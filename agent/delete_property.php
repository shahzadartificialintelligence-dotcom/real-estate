<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in agents
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];
$property_id = $_GET['id'] ?? null;

if (!$property_id) {
    die("Property ID missing.");
}

// Fetch property to check ownership and get image
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND agent_id = ?");
$stmt->execute([$property_id, $agent_id]);
$prop = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prop) {
    die("Property not found or you don't have permission to delete it.");
}

// Delete property image if exists
if ($prop['image'] && file_exists(__DIR__ . "/../uploads/" . $prop['image'])) {
    unlink(__DIR__ . "/../uploads/" . $prop['image']);
}

// Delete property from database
$stmt = $pdo->prepare("DELETE FROM properties WHERE id = ? AND agent_id = ?");
if ($stmt->execute([$property_id, $agent_id])) {
    header("Location: my_properties.php?msg=deleted");
    exit();
} else {
    die("Failed to delete property. Try again.");
}
?>
