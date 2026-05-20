<?php include 'header.php'; ?>

<div class="hero">
    <h1 class="display-4 fw-bold">Find Your Dream Property</h1>
    <p class="lead">Buy, Rent, or Sell properties with ease</p>
</div>

<!-- Search Form -->
<div class="container my-5 py-5">
    <h2 class="text-center mb-4 display-6 fw-bold">Search for a Property</h2>
    <form method="get" action="" class="row g-3 justify-content-center">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control form-control-lg"
                   placeholder="Keyword (e.g., house, shop, flat)" 
                   value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <select name="city_id" class="form-select form-select-lg">
                <option value="">Select City</option>
                <?php
                $cities = $pdo->query("SELECT * FROM cities ORDER BY city_name")->fetchAll();
                foreach ($cities as $city) {
                    $selected = (isset($_GET['city_id']) && $_GET['city_id'] == $city['id']) ? 'selected' : '';
                    echo "<option value='{$city['id']}' $selected>{$city['city_name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-lg w-100" type="submit">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
    </form>
</div>

<!-- Properties Section -->
<div class="container my-5">
    <h2 class="text-center mb-5 display-6 fw-bold">Properties</h2>
    <div class="row">
        <?php
        $sql = "SELECT p.*, c.city_name 
                FROM properties p 
                LEFT JOIN cities c ON p.city_id = c.id 
                WHERE 1 ";
        $params = [];

        if (!empty($_GET['keyword'])) {
            $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)";
            $params[] = "%" . $_GET['keyword'] . "%";
            $params[] = "%" . $_GET['keyword'] . "%";
        }
        if (!empty($_GET['city_id'])) {
            $sql .= " AND p.city_id = ?";
            $params[] = $_GET['city_id'];
        }
        $sql .= " ORDER BY p.created_at DESC LIMIT 12";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $properties = $stmt->fetchAll();

        if ($properties) {
            foreach ($properties as $prop): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card property-card shadow-sm">
                        <img src="uploads/<?= htmlspecialchars($prop['image'] ?? 'default.jpg') ?>" class="card-img-top" alt="Property Image">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($prop['title']) ?></h5>
                            <p class="card-text text-muted"><?= substr(htmlspecialchars($prop['description']), 0, 80) ?>...</p>
                            <ul class="list-unstyled mt-3">
                                <li><strong><i class="fas fa-map-marker-alt"></i> City:</strong> <?= htmlspecialchars($prop['city_name']) ?></li>
                                <li><strong><i class="fas fa-dollar-sign"></i> Price:</strong> $<?= number_format($prop['price']) ?></li>
                                <li><strong><i class="fas fa-tag"></i> Status:</strong> <?= ucfirst(htmlspecialchars($prop['status'])) ?></li>
                            </ul>
                            <a href="admin/search_property.php?id=<?= $prop['id'] ?>" class="btn btn-primary mt-3 w-100">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach;
        } else {
            echo "<p class='text-center'>No properties found.</p>";
        }
        ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4">
    <div class="container">
        <p class="mb-0">© <?= date('Y') ?> RealEstate Management System. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    });
</script>
</body>
</html>
