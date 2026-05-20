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
        // Insert reply into answers table
        $stmt = $pdo->prepare("INSERT INTO answers (enquiry_id, responder_id, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$enquiry_id, $agent_id, $reply_msg]);

        // Update enquiry status to replied
        $stmt2 = $pdo->prepare("UPDATE enquiries SET status = 'replied' WHERE id = ? AND agent_id = ?");
        $stmt2->execute([$enquiry_id, $agent_id]);

        $msg = "<div class='alert alert-success'>✅ Reply sent successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>❌ Reply cannot be empty!</div>";
    }
}

// Fetch all enquiries assigned to this agent
$enquiries_stmt = $pdo->prepare("
    SELECT e.*, p.title AS property_title, u.name AS user_name
    FROM enquiries e
    INNER JOIN properties p ON e.property_id = p.id
    INNER JOIN users u ON e.user_id = u.id
    WHERE e.agent_id = ?
    ORDER BY e.created_at DESC
");
$enquiries_stmt->execute([$agent_id]);
$enquiries = $enquiries_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agent Dashboard - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }
        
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
</head>
<body>
<?php require_once('header.php'); ?>

    <h2 class="mb-4">📬 Received Enquiries</h2>
    <?= $msg ?>

    <?php if ($enquiries): ?>
        <?php foreach ($enquiries as $enq): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Property:</strong> <?= htmlspecialchars($enq['property_title']) ?>
                    <span class="badge <?= $enq['status'] === 'replied' ? 'bg-success' : 'bg-warning' ?>">
                        <?= ucfirst($enq['status']) ?>
                    </span>
                </div>
                <div class="card-body">
                    <p><strong>From User:</strong> <?= htmlspecialchars($enq['user_name']) ?></p>
                    <p><strong>Message:</strong> <?= nl2br(htmlspecialchars($enq['message'])) ?></p>

                    <?php
                    // Fetch previous replies for this enquiry
                    $answers_stmt = $pdo->prepare("SELECT * FROM answers WHERE enquiry_id = ? ORDER BY created_at ASC");
                    $answers_stmt->execute([$enq['id']]);
                    $answers = $answers_stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>

                    <?php if ($answers): ?>
                        <div class="mt-3">
                            <h6>Replies:</h6>
                            <?php foreach ($answers as $ans): ?>
                                <div class="border rounded p-2 mb-2 bg-light">
                                    <small>
                                        <strong>
                                        <?= $ans['responder_id'] === $agent_id ? 'You' : 'Other' ?>
                                        </strong> at <?= $ans['created_at'] ?>:
                                    </small>
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($ans['message'])) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="mt-3">
                        <input type="hidden" name="enquiry_id" value="<?= $enq['id'] ?>">
                        <div class="input-group">
                            <input type="text" name="reply" class="form-control" placeholder="Write a reply..." required>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">No enquiries assigned to you yet.</div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
