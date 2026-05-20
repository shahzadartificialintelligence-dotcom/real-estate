<style>
/* Header and Navigation */
.header {
    background-color: #2c3e50;
    color: #fff;
    padding: 1.5rem 0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.header .navbar-brand {
    font-weight: 700;
    font-size: 1.5rem;
}

.navbar-nav .nav-link {
    color: #fff;
    font-weight: 600;
    margin: 0 10px;
    position: relative;
    transition: all 0.3s ease;
}

.navbar-nav .nav-link:hover {
    color: #1abc9c !important;
    transform: translateY(-3px);
}

.navbar-nav .nav-link::after {
    content: '';
    display: block;
    width: 0;
    height: 3px;
    background: #1abc9c;
    position: absolute;
    bottom: -5px;
    left: 0;
    transition: width 0.3s ease-in-out;
}

.navbar-nav .nav-link:hover::after {
    width: 100%;
}
</style>

<header class="header">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-building me-2"></i>Real Estate
        </a>
        <nav class="navbar navbar-expand-lg navbar-dark p-0">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ownerNavbar" aria-controls="ownerNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="ownerNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_property.php"><i class="fas fa-plus-circle me-1"></i>Add Property</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_properties.php"><i class="fas fa-list me-1"></i>My Properties</a></li>
                    <li class="nav-item"><a class="nav-link" href="received_enquiries.php"><i class="fas fa-inbox me-1"></i>Enquiries</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i>Profile
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="profile.php">👤 View Profile</a></li>
                            <li><a class="dropdown-item" href="edit_profile.php">✏️ Edit Profile</a></li>
                            <li><a class="dropdown-item" href="change_password.php">🔑 Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">🚪 Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>