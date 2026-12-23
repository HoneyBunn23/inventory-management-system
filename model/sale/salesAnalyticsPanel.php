<?php
session_start();

if (!isset($_SESSION['loggedIn'])) {
    http_response_code(401);
    exit('Please log in first.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Sales Analytics</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.1/dist/css/bootstrap.min.css">

</head>
<body>
<!-- =====================================
     SALES ANALYTICS IMPROVEMENT
====================================== -->

<div class="card card-outline-secondary my-4">

    <!-- Analytics Header -->
    <div class="card-header">

        Sales Analytics

        <button type="button"
                class="btn btn-warning btn-sm float-right"
                id="refreshSalesAnalytics">

            Refresh

        </button>

    </div>

    <div class="card-body">

        <p class="text-muted">
            View overall sales performance and
            best-selling items.
        </p>

        <!-- Error / Status Message -->
        <div id="salesAnalyticsMessage"
             role="status"></div>

        <!-- =================================
             SUMMARY CARDS
        ================================== -->

        <div class="row mb-4">

            <!-- Total Revenue -->
            <div class="col-md-4 mb-3">

                <div class="card border-success h-100">

                    <div class="card-body">

                        <h6 class="text-muted">
                            Total Sales Revenue
                        </h6>

                        <h3 class="text-success"
                            id="analyticsTotalRevenue">

                            --

                        </h3>

                    </div>

                </div>

            </div>

            <!-- Total Sales -->
            <div class="col-md-4 mb-3">

                <div class="card border-primary h-100">

                    <div class="card-body">

                        <h6 class="text-muted">
                            Total Sales Records
                        </h6>

                        <h3 class="text-primary"
                            id="analyticsTotalSales">

                            --

                        </h3>

                    </div>

                </div>

            </div>

            <!-- Total Items Sold -->
            <div class="col-md-4 mb-3">

                <div class="card border-warning h-100">

                    <div class="card-body">

                        <h6 class="text-muted">
                            Total Items Sold
                        </h6>

                        <h3 class="text-warning"
                            id="analyticsTotalItems">

                            --

                        </h3>

                    </div>

                </div>

            </div>

        </div>

        <!-- =================================
             SALES GRAPHS
        ================================== -->

        <div class="row">

            <!-- Monthly Sales Chart -->
            <div class="col-lg-6 mb-3">

                <div class="card h-100">

                    <div class="card-header">

                        Monthly Sales Revenue

                    </div>

                    <div class="card-body">

                        <div style="position: relative;
                                    height: 300px;">

                            <canvas id="monthlySalesChart"
                                    role="img"
                                    aria-label="Monthly sales revenue chart">
                            </canvas>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Best-Selling Items Chart -->
            <div class="col-lg-6 mb-3">

                <div class="card h-100">

                    <div class="card-header">

                        Top 5 Best-Selling Items

                    </div>

                    <div class="card-body">

                        <div style="position: relative;
                                    height: 300px;">

                            <canvas id="topSellingItemsChart"
                                    role="img"
                                    aria-label="Best-selling items chart">
                            </canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Chart.js Library -->
 
<!-- Chart.js Library -->


<!-- =====================================
     SALES ANALYTICS JAVASCRIPT
====================================== -->

<!-- Chart.js Library -->
<script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    let monthlyChart = null;
    let topItemsChart = null;
    let loading = false;

    const refreshButton = document.getElementById(
        "refreshSalesAnalytics"
    );

    const message = document.getElementById(
        "salesAnalyticsMessage"
    );

    // =====================================
    // LOAD SALES DATA FROM DATABASE
    // =====================================

    async function loadSalesAnalytics() {

        if (loading) return;

        loading = true;
        refreshButton.disabled = true;

        // Display loading message
        message.className = "alert alert-info";
        message.textContent = "Loading sales analytics...";

        try {

            if (typeof Chart === "undefined") {
                throw new Error(
                    "Chart.js could not load. Check your internet connection."
                );
            }

            const response = await fetch(
                "salesAnalytics.php",
                { cache: "no-store" }
            );

            const data = await response.json();

            if (!response.ok || data.error) {
                throw new Error(
                    data.error || "Unable to load sales data."
                );
            }

            // =================================
            // UPDATE SUMMARY CARDS
            // =================================

            document.getElementById(
                "analyticsTotalRevenue"
            ).textContent = Number(
                data.summary.totalRevenue
            ).toLocaleString("en-MY", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            document.getElementById(
                "analyticsTotalSales"
            ).textContent = Number(
                data.summary.totalSales
            ).toLocaleString("en-MY");

            document.getElementById(
                "analyticsTotalItems"
            ).textContent = Number(
                data.summary.totalItems
            ).toLocaleString("en-MY");

            // Remove previous graphs
            if (monthlyChart) {
                monthlyChart.destroy();
            }

            if (topItemsChart) {
                topItemsChart.destroy();
            }

            // =================================
            // MONTHLY SALES REVENUE GRAPH
            // =================================

            const monthlyLabels = data.monthlySales.map(
                row => row.month
            );

            const monthlyRevenue = data.monthlySales.map(
                row => Number(row.revenue)
            );

            monthlyChart = new Chart(
                document.getElementById("monthlySalesChart"),
                {
                    type: "bar",

                    data: {

                        labels: monthlyLabels,

                        datasets: [{

                            label: "Sales Revenue",

                            data: monthlyRevenue,

                            backgroundColor:
                                "rgba(0, 123, 255, 0.65)",

                            borderColor:
                                "rgba(0, 123, 255, 1)",

                            borderWidth: 1,

                            borderRadius: 4

                        }]
                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        scales: {

                            y: {
                                beginAtZero: true,

                                title: {
                                    display: true,
                                    text: "Revenue"
                                }
                            },

                            x: {
                                title: {
                                    display: true,
                                    text: "Month"
                                }
                            }
                        }
                    }
                }
            );

            // =================================
            // TOP 5 BEST-SELLING ITEMS GRAPH
            // =================================

            const itemLabels = data.topItems.map(
                row => row.itemName +
                    " (#" + row.itemNumber + ")"
            );

            const itemQuantities = data.topItems.map(
                row => Number(row.totalQuantity)
            );

            topItemsChart = new Chart(
                document.getElementById("topSellingItemsChart"),
                {
                    type: "bar",

                    data: {

                        labels: itemLabels,

                        datasets: [{

                            label: "Quantity Sold",

                            data: itemQuantities,

                            backgroundColor: [
                                "#28a745",
                                "#007bff",
                                "#ffc107",
                                "#17a2b8",
                                "#fd7e14"
                            ],

                            borderRadius: 4

                        }]
                    },

                    options: {

                        indexAxis: "y",

                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {

                            legend: {
                                display: false
                            }
                        },

                        scales: {

                            x: {
                                beginAtZero: true,

                                ticks: {
                                    precision: 0
                                },

                                title: {
                                    display: true,
                                    text: "Quantity Sold"
                                }
                            }
                        }
                    }
                }
            );

            // Show empty database message
            if (Number(data.summary.totalSales) === 0) {

                message.className = "alert alert-warning";

                message.textContent =
                    "No sales records found. Add a sale to view analytics.";

            } else {

                message.className = "";
                message.textContent = "";

            }

        } catch (error) {

            message.className = "alert alert-danger";

            message.textContent =
                "Unable to load sales analytics. " +
                error.message;

            console.error(error);

        } finally {

            loading = false;
            refreshButton.disabled = false;

        }

    }

    // =====================================
    // REFRESH BUTTON
    // =====================================

    refreshButton.addEventListener(
        "click",
        loadSalesAnalytics
    );

    // =====================================
    // LOAD GRAPHS WHEN SALE TAB IS OPENED
    // =====================================

    loadSalesAnalytics();

});

</script>
</body>
</html>
