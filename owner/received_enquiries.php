<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure only logged-in owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enquiry_id'], $_POST['reply'])) {
    $enquiry_id = intval($_POST['enquiry_id']);
    $reply = trim($_POST['reply']);

    if ($reply !== "") {
        // Insert into answers
        $insert = $pdo->prepare("INSERT INTO answers (enquiry_id, responder_id, message, created_at) VALUES (?, ?, ?, NOW())");
        $insert->execute([$enquiry_id, $owner_id, $reply]);

        // Update enquiry status
        $update = $pdo->prepare("UPDATE enquiries SET status = 'replied' WHERE id = ?");
        $update->execute([$enquiry_id]);
    }

    // Redirect to avoid resubmission
    header("Location: received_enquiries.php");
    exit();
}

// Fetch enquiries for this owner's properties
$stmt = $pdo->prepare("SELECT e.*, 
                             p.title AS property_title, 
                             u.name AS customer_name, 
                             u.email AS customer_email 
                       FROM enquiries e
                       INNER JOIN properties p ON e.property_id = p.id
                       INNER JOIN users u ON e.user_id = u.id
                       WHERE p.owner_id = ?
                       ORDER BY e.created_at DESC");
$stmt->execute([$owner_id]);
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mark all unseen enquiries as 'viewed'
$update = $pdo->prepare("UPDATE enquiries e
                         INNER JOIN properties p ON e.property_id = p.id
                         SET e.status = 'viewed'
                         WHERE p.owner_id = ? AND e.status = 'pending'");
$update->execute([$owner_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard</title>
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
      
        .dashboard-welcome {
            background: linear-gradient(135deg, #3498db, #1abc9c);
            color: #fff;
            padding: 4rem 2rem;
            border-radius: 15px;
            text-align: center;
            margin-top: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .dashboard-welcome h1 {
            font-weight: 700;
            font-size: 3rem;
        }

        .dashboard-welcome p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 1rem auto 0;
        }
        
        .dashboard-section {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
        }
        
        .info-card {
            background-color: #fff;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .info-card .icon {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .info-card h4 {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .info-card p {
            color: #7f8c8d;
        }
    </style>
</head>
<body>
<?php require_once('header.php'); ?>
<div class="container mt-5">
    <h2 class="text-center mb-5"><i class="fas fa-inbox me-2"></i>Received Enquiries</h2>
    <?php if ($enquiries): ?>
        <div class="row g-4">
            <?php foreach ($enquiries as $enq): ?>
                <?php
                // Fetch replies for this enquiry
                $replyStmt = $pdo->prepare("SELECT * FROM answers WHERE enquiry_id = ? ORDER BY created_at ASC");
                $replyStmt->execute([$enq['id']]);
                $replies = $replyStmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                <div class="col-12">
                    <div class="card shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0">Enquiry for: <strong><?= htmlspecialchars($enq['property_title']) ?></strong></h5>
                            <span class="badge rounded-pill bg-<?= $enq['status'] === 'pending' ? 'warning' : ($enq['status'] === 'viewed' ? 'info' : ($enq['status'] === 'replied' ? 'success' : 'secondary')) ?>">
                                <?= ucfirst($enq['status']) ?>
                            </span>
                        </div>
                        <p><strong>From:</strong> <?= htmlspecialchars($enq['customer_name']) ?> (<?= htmlspecialchars($enq['customer_email']) ?>)</p>
                        <p><strong>Date:</strong> <?= htmlspecialchars($enq['created_at']) ?></p>
                        <div class="p-3 bg-light rounded mb-3">
                            <p><?= nl2br(htmlspecialchars($enq['message'])) ?></p>
                        </div>

                        <!-- Previous replies -->
                        <?php if ($replies): ?>
                            <div class="mb-3">
                                <strong>Replies:</strong>
                                <?php foreach ($replies as $r): ?>
                                    <div class="p-2 mb-2 bg-success text-white rounded">
                                        <?= nl2br(htmlspecialchars($r['message'])) ?>
                                        <div class="small text-light"><?= $r['created_at'] ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Reply form -->
                        <form method="post" class="mt-2">
                            <input type="hidden" name="enquiry_id" value="<?= $enq['id'] ?>">
                            <div class="mb-2">
                                <textarea name="reply" class="form-control" rows="3" placeholder="Write your reply..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-reply me-1"></i>Send Reply</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            <p>You have no enquiries received for your properties yet.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
