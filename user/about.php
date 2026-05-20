<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

// Only logged-in user can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - User Panel</title>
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
        
        .about-section {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 3rem;
            text-align: center;
            animation: fadeIn 1s ease-out;
        }

        .about-section h2 {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            font-size: 2.5rem;
        }

        .about-section p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            max-width: 800px;
            margin: 0 auto 1rem auto;
        }
        
        .about-image {
            max-width: 100%;
            height: auto;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.4s ease;
        }
        
        .about-image:hover {
            transform: scale(1.02) rotate(1deg);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<?php require_once('header.php');?> 

<div class="container">
    <div class="about-section">
        <h2 class="mb-4">Welcome to Our Real Estate Platform</h2>
        <img src="../assets/images/user-about1.jpg" class="about-image" alt="About Us Image">
        <p>
            This platform helps users easily find properties listed by owners and agents. 
            You can search, view details, and contact property owners or agents directly.
        </p>
        <p>
            We aim to connect buyers, sellers, and renters with transparent and efficient communication, 
            making the real estate journey seamless for everyone. Our commitment is to provide a user-friendly 
            experience with accurate and up-to-date property listings.
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>