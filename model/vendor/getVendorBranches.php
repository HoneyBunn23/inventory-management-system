
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['loggedIn'])) {
    http_response_code(401);
    echo json_encode([]);
    exit();
}

require_once('../../inc/config/constants.php');
require_once('../../inc/config/db.php');

$vendorID = filter_input(
    INPUT_GET,
    'vendorID',
    FILTER_VALIDATE_INT
);

if (!$vendorID || $vendorID < 1) {
    echo json_encode([]);
    exit();
}

$sql = "SELECT branch_id, branch_name
        FROM branches
        WHERE vendorID = ?
        AND status = 'Active'
        ORDER BY branch_name ASC";

$stmt = $conn->prepare($sql);

$stmt->execute([$vendorID]);

$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($branches);
