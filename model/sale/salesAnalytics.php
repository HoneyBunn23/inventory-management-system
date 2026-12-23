<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

// Prevent unauthorized access
if (!isset($_SESSION['loggedIn'])) {
    http_response_code(401);

    echo json_encode([
        'error' => 'Please log in first.'
    ]);

    exit();
}

// Existing database connection
require_once('../../inc/config/constants.php');
require_once('../../inc/config/db.php');

try {

    // =====================================
    // 1. TOTAL SALES SUMMARY
    // =====================================

    $summarySql = "
        SELECT
            COUNT(saleID) AS totalSales,
            COALESCE(SUM(quantity), 0) AS totalItems,
            COALESCE(
                SUM(
                    quantity * unitPrice *
                    (1 - discount / 100)
                ), 0
            ) AS totalRevenue
        FROM sale
    ";

    $summaryStatement = $conn->query($summarySql);

    $summary = $summaryStatement->fetch(
        PDO::FETCH_ASSOC
    );

    // =====================================
    // 2. MONTHLY SALES REVENUE
    // =====================================

    $monthlySql = "
        SELECT
            DATE_FORMAT(saleDate, '%Y-%m') AS month,
            SUM(
                quantity * unitPrice *
                (1 - discount / 100)
            ) AS revenue

        FROM sale

        GROUP BY DATE_FORMAT(saleDate, '%Y-%m')

        ORDER BY month ASC
    ";

    $monthlyStatement = $conn->query($monthlySql);

    $monthlySales = $monthlyStatement->fetchAll(
        PDO::FETCH_ASSOC
    );

    // =====================================
    // 3. TOP 5 BEST-SELLING ITEMS
    // =====================================

    $topItemsSql = "
        SELECT
            itemNumber,
            MAX(itemName) AS itemName,
            SUM(quantity) AS totalQuantity

        FROM sale

        GROUP BY itemNumber

        ORDER BY totalQuantity DESC, itemNumber ASC

        LIMIT 5
    ";

    $topItemsStatement = $conn->query($topItemsSql);

    $topItems = $topItemsStatement->fetchAll(
        PDO::FETCH_ASSOC
    );

    // Return data to the graphs
    echo json_encode([
        'summary' => $summary,
        'monthlySales' => $monthlySales,
        'topItems' => $topItems
    ], JSON_INVALID_UTF8_SUBSTITUTE);

} catch (PDOException $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        'error' => 'Unable to retrieve sales analytics.'
    ]);
}
?>