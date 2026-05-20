<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in users can delete
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $property_id = intval($_POST['delete_id']);
    $user_id = $_SESSION['user_id'];

    try {
        // ✅ Check property exists and belongs to logged-in user (owner or agent)
        $stmt = $pdo->prepare("SELECT owner_id, agent_id FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$property) {
            throw new Exception("Property not found.");
        }

        if ($property['owner_id'] != $user_id && $property['agent_id'] != $user_id) {
            throw new Exception("You do not have permission to delete this property.");
        }

        // ✅ First delete all extra images (records only)
        $stmt_del_imgs = $pdo->prepare("DELETE FROM property_images WHERE property_id = ?");
        $stmt_del_imgs->execute([$property_id]);

        // ✅ Then delete property itself
        $stmt_del = $pdo->prepare("DELETE FROM properties WHERE id = ?");
        $stmt_del->execute([$property_id]);

        // ✅ Redirect with success message
        header("Location: my_properties.php?msg=deleted");
        exit();

    } catch (Exception $e) {
        header("Location: my_properties.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: my_properties.php");
    exit();
}
