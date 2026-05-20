<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../functions/functions.php');

// Protect page: only allow admin
if(!isLoggedIn()){
    redirect('../login.php');
}

$user = getUserById($_SESSION['user_id']);
if($user['role'] !== 'admin'){
    die("Access denied. Admins only.");
}

// Fetch statistics
$total_properties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$total_owners = $pdo->query("SELECT COUNT(*) FROM users WHERE role='owner'")->fetchColumn();
$total_agents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='agent'")->fetchColumn();
$total_buyers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$total_countries = $pdo->query("SELECT COUNT(*) FROM countries")->fetchColumn();
$total_states = $pdo->query("SELECT COUNT(*) FROM states")->fetchColumn();
$total_cities = $pdo->query("SELECT COUNT(*) FROM cities")->fetchColumn();
$total_property_types = $pdo->query("SELECT COUNT(*) FROM property_types")->fetchColumn();

// Include the separate header file
require_once('header.php');

?>
<style>
    /* Main Content */
    .dashboard-main {
        padding: 2rem;
    }

    .dashboard-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
    }

    /* Stat Cards */
    .stat-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-card .icon {
        font-size: 3rem;
        color: #3498db;
    }
    
    .stat-card .card-content {
        text-align: right;
    }
    
    .stat-card .card-content h3 {
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-card .card-content p {
        margin-bottom: 0;
        color: #777;
        font-size: 1.1rem;
    }

    /* Color variations for icons */
    .stat-card:nth-child(1) .icon { color: #1abc9c; } /* Properties */
    .stat-card:nth-child(2) .icon { color: #e67e22; } /* Owners */
    .stat-card:nth-child(3) .icon { color: #c0392b; } /* Agents */
    .stat-card:nth-child(4) .icon { color: #9b59b6; } /* Buyers */
    .stat-card:nth-child(5) .icon { color: #34495e; } /* Countries */
    .stat-card:nth-child(6) .icon { color: #2ecc71; } /* States */
    .stat-card:nth-child(7) .icon { color: #f1c40f; } /* Cities */
    .stat-card:nth-child(8) .icon { color: #3498db; } /* Property Types */
</style>

<div class="container-fluid dashboard-main">
    <h1 class="dashboard-title">Welcome, Admin!</h1>
    <div class="row g-4 mt-4">

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-building"></i></div>
                <div class="card-content">
                    <h3><?= $total_properties ?></h3>
                    <p>Total Properties</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-user-tie"></i></div>
                <div class="card-content">
                    <h3><?= $total_owners ?></h3>
                    <p>Total Owners</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-handshake"></i></div>
                <div class="card-content">
                    <h3><?= $total_agents ?></h3>
                    <p>Total Agents</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-users"></i></div>
                <div class="card-content">
                    <h3><?= $total_buyers ?></h3>
                    <p>Total Buyers</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-globe-americas"></i></div>
                <div class="card-content">
                    <h3><?= $total_countries ?></h3>
                    <p>Total Countries</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-map-marked-alt"></i></div>
                <div class="card-content">
                    <h3><?= $total_states ?></h3>
                    <p>Total States</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-city"></i></div>
                <div class="card-content">
                    <h3><?= $total_cities ?></h3>
                    <p>Total Cities</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-home"></i></div>
                <div class="card-content">
                    <h3><?= $total_property_types ?></h3>
                    <p>Property Types</p>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>