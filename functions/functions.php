<?php
require_once(__DIR__ . '/../config/db.php');

/**
 * Fetch all rows from a table
 * @param string $table
 * @return array
 */
function getAll($table) {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM `$table` ORDER BY id DESC");
    return $stmt->fetchAll();
}

/**
 * Fetch a single row by ID
 * @param string $table
 * @param int $id
 * @return array|null
 */
function getById($table, $id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirect to another page
 * @param string $url
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Get user by ID
 * @param int $user_id
 * @return array|null
 */
function getUserById($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

/**
 * Verify login credentials
 * @param string $email
 * @param string $password
 * @return array|false
 */
function verifyLogin($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

/**
 * Get properties with optional filters
 * @param array $filters (type_id, city_id, status)
 * @return array
 */
function getProperties($filters = []) {
    global $pdo;
    $sql = "SELECT p.*, pt.type_name, c.city_name, s.state_name, co.country_name 
            FROM properties p
            JOIN property_types pt ON p.type_id = pt.id
            JOIN cities c ON p.city_id = c.id
            JOIN states s ON p.state_id = s.id
            JOIN countries co ON p.country_id = co.id
            WHERE 1=1";
    $params = [];

    if (!empty($filters['type_id'])) {
        $sql .= " AND p.type_id = ?";
        $params[] = $filters['type_id'];
    }
    if (!empty($filters['city_id'])) {
        $sql .= " AND p.city_id = ?";
        $params[] = $filters['city_id'];
    }
    if (!empty($filters['status'])) {
        $sql .= " AND p.status = ?";
        $params[] = $filters['status'];
    }

    $sql .= " ORDER BY p.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Add a new enquiry
 * @param array $data (property_id, user_id, message)
 * @return bool
 */
function addEnquiry($data) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO enquiries (property_id, user_id, message, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
    return $stmt->execute([$data['property_id'], $data['user_id'], $data['message']]);
}

/**
 * Add a new review
 * @param array $data (property_id, user_id, review_text, rating)
 * @return bool
 */
function addReview($data) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO reviews (property_id, user_id, review_text, rating, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
    return $stmt->execute([$data['property_id'], $data['user_id'], $data['review_text'], $data['rating']]);
}

/**
 * Sanitize input to prevent XSS
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags($data));
}
?>
