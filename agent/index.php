<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];
$msg = "";

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'], $_POST['enquiry_id'])) {
    $enquiry_id = $_POST['enquiry_id'];
    $reply_msg  = trim($_POST['reply']);

    if ($reply_msg !== "") {
        $stmt = $pdo->prepare("INSERT INTO answers (enquiry_id, responder_id, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$enquiry_id, $agent_id, $reply_msg]);

        $stmt2 = $pdo->prepare("UPDATE enquiries SET status = 'replied' WHERE id = ? AND agent_id = ?");
        $stmt2->execute([$enquiry_id, $agent_id]);

        $msg = "<div class='alert alert-success'>✅ Reply sent successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Reply cannot be empty!</div>";
    }
}

// Total properties listed by agent
$total_properties_stmt = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE agent_id = ?");
$total_properties_stmt->execute([$agent_id]);
$total_properties = $total_properties_stmt->fetchColumn();

// Total enquiries assigned to agent
$total_enquiries_stmt = $pdo->prepare("SELECT COUNT(*) FROM enquiries WHERE agent_id = ?");
$total_enquiries_stmt->execute([$agent_id]);
$total_enquiries = $total_enquiries_stmt->fetchColumn();

// Total replies given by agent
$total_replies_stmt = $pdo->prepare("SELECT COUNT(*) FROM answers WHERE responder_id = ?");
$total_replies_stmt->execute([$agent_id]);
$total_replies = $total_replies_stmt->fetchColumn();

// Include the header file
require_once('header.php'); 
?>

<style>
    /* Main Content */
    .container {
        margin-top: 3rem;
        margin-bottom: 3rem;
    }
    
    h2 {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 2rem;
        text-align: center;
    }

    .stats-card {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        padding: 2rem;
        text-align: center;
        transition: transform 0.3s ease;
        height: 100%; /* Ensure all cards have the same height */
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-card i {
        font-size: 3rem;
        color: #3498db;
        margin-bottom: 1rem;
    }

    .stats-card h3 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .stats-card p {
        font-weight: 500;
        color: #7f8c8d;
        margin-bottom: 0;
    }
</style>

<div class="container mt-4">
    <div class="row g-4 mb-5">
        <div class="col-lg-4 col-md-6">
            <div class="stats-card">
                <i class="fas fa-list-alt"></i>
                <h3><?= $total_properties ?></h3>
                <p>Properties Listed</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stats-card">
                <i class="fas fa-envelope-open-text"></i>
                <h3><?= $total_enquiries ?></h3>
                <p>Total Enquiries</p>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="stats-card">
                <i class="fas fa-reply-all"></i>
                <h3><?= $total_replies ?></h3>
                <p>Replies Given</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>