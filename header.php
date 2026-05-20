<?php
session_start();
require_once __DIR__ . '/config/db.php'; 
require_once __DIR__ . '/functions/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Real Estate Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            overflow-x: hidden;
        }

        /* Navbar Styles */
        .navbar {
            background-color: transparent !important;
            transition: background-color 0.4s ease-in-out;
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }
        .navbar.scrolled {
            background-color: #212529 !important;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700 !important;
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #fff !important;
            transition: all 0.3s ease;
        }
        .navbar-brand:hover {
            color: #17a2b8 !important;
            transform: scale(1.05);
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 600;
            margin: 0 10px;
            position: relative;
            transition: all 0.3s ease;
        }
        .navbar-nav .nav-link::after {
            content: '';
            display: block;
            width: 0;
            height: 3px;
            background: #17a2b8;
            position: absolute;
            bottom: -5px;
            left: 0;
            transition: width 0.3s ease-in-out;
        }
        .navbar-nav .nav-link:hover {
            color: #17a2b8 !important;
            transform: translateY(-3px);
        }
        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('assets/images/home-banner.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            animation: hero-fade-in 1.5s ease-out;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: slide-up 1s ease-out;
        }
        .hero p {
            font-size: 1.5rem;
            font-weight: 300;
            animation: slide-up 1.2s ease-out;
        }

        /* Property Cards */
        .property-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            transform-style: preserve-3d;
            background: #fff;
            border: none;
        }
        .property-card:hover {
            transform: translateY(-10px) rotateX(5deg) scale(1.03);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            z-index: 10;
        }
        .property-card img {
            height: 250px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
        .card-body {
            padding: 25px;
        }
        .btn-primary {
            background-color: #17a2b8;
            border-color: #17a2b8;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #138496;
            border-color: #138496;
            transform: translateY(-2px);
        }

        /* Animations */
        @keyframes hero-fade-in { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slide-up {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Footer */
        footer {
            background-color: #212529 !important;
            color: #f8f9fa !important;
            padding: 2rem 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🏠 RealEstate</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="user/index.php">Buyer</a></li>
        <li class="nav-item"><a class="nav-link" href="agent/index.php">Agent</a></li>
        <li class="nav-item"><a class="nav-link" href="owner/index.php">Owner</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>
