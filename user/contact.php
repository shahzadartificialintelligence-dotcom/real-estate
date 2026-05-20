<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Ensure logged in user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $property_id = $_POST['property_id'] ?? null;
    $message = trim($_POST['message']);
    $status = 'pending';

    if ($property_id && $message !== '') {
        // Get owner and agent from properties table
        $stmt = $pdo->prepare("SELECT owner_id, agent_id FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        $property = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($property) {
            $owner_id = $property['owner_id'];
            $agent_id = !empty($property['agent_id']) ? $property['agent_id'] : null;

            // Insert enquiry
            $stmt = $pdo->prepare("INSERT INTO enquiries 
                (property_id, user_id, owner_id, agent_id, message, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$property_id, $user_id, $owner_id, $agent_id, $message, $status]);

            $success = "Your message has been sent successfully!";
        } else {
            $error = "Invalid property selected.";
        }
    } else {
        $error = "Please select a property and write a message.";
    }
}

// Fetch user's enquiries with property titles
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT e.*, p.title AS property_title 
                       FROM enquiries e
                       INNER JOIN properties p ON e.property_id = p.id
                       WHERE e.user_id = ?
                       ORDER BY e.created_at DESC");
$stmt->execute([$user_id]);
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User contact</title>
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
        
        /* Property Cards */
        .property-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            transform-style: preserve-3d;
            border: none;
        }

        /* 3D Hover Effect for Cards */
        .property-card:hover {
            transform: translateY(-10px) rotateY(5deg) scale(1.03);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .property-card h3 {
            font-weight: 600;
            color: #34495e;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .property-card p {
            margin-bottom: 0.5rem;
            color: #555;
        }

        .property-card a {
            display: inline-block;
            margin-top: 1rem;
            padding: 10px 20px;
            background-color: #1abc9c;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        
        .property-card a:hover {
            background-color: #16a085;
            transform: translateY(-2px);
        }

    </style>
</head>
<body>
<?php require_once('header.php');?> 

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2>✉️ Contact Us</h2>
            <?php if ($error): ?><div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div><?php endif; ?>

            <!-- Send form -->
            <div class="contact-form-container mb-5">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Select Property</label>
                        <select name="property_id" class="form-control" required>
                            <option value="">-- Choose Property --</option>
                            <?php
                            $stmt = $pdo->query("SELECT id, title FROM properties ORDER BY created_at DESC");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['id']}'>" . htmlspecialchars($row['title']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                </form>
            </div>

            <!-- Sent Enquiries -->
            <h3 class="mb-4">📬 Your Enquiries</h3>
            <?php if ($enquiries): ?>
                <?php foreach ($enquiries as $enq): ?>
                    <?php
                    // Fetch replies for this enquiry
                    $replyStmt = $pdo->prepare("SELECT a.*, u.name AS responder_name, u.role AS responder_role
                                                FROM answers a
                                                INNER JOIN users u ON a.responder_id = u.id
                                                WHERE a.enquiry_id = ?
                                                ORDER BY a.created_at ASC");
                    $replyStmt->execute([$enq['id']]);
                    $replies = $replyStmt->fetchAll(PDO::FETCH_ASSOC);

                    $statusClass = $enq['status'] === 'pending' ? 'warning' : ($enq['status'] === 'viewed' ? 'info' : 'success');
                    ?>
                    <div class="enquiry-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?= htmlspecialchars($enq['property_title']) ?></h5>
                            <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($enq['status']) ?></span>
                        </div>
                        <p class="mt-2"><strong>You:</strong> <?= nl2br(htmlspecialchars($enq['message'])) ?></p>
                        <small class="text-muted"><?= $enq['created_at'] ?></small>

                        <?php if ($replies): ?>
                            <div class="mt-3">
                                <strong>Replies:</strong>
                                <?php foreach ($replies as $r): ?>
                                    <div class="reply-box">
                                        <p class="mb-1"><?= nl2br(htmlspecialchars($r['message'])) ?></p>
                                        <small class="text-muted">
                                            Answered by <?= ucfirst($r['responder_role']) ?>: <?= htmlspecialchars($r['responder_name']) ?> | <?= $r['created_at'] ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">You haven’t sent any enquiries yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
