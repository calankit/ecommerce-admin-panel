<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="../Assets/Css/sidebar.css">
</head>

<body>
    <!-- Toggle Button (only visible on small screens) -->
    <nav class="navbar navbar-dark bg-dark d-md-none px-3">
        <button class="btn thm" id="toggleSidebar">
            <i class="bi bi-list"></i> Menu
        </button>
    </nav>

    <div class="sidebar d-flex flex-column p-3 text-light " id="sidebar">
        <div class="sidebar-header">Admin Panel</div>

        <a href="./index.html" class="nav-link">
            <i class="bi bi-speedometer me-2"></i> Dashboard
        </a>

        <!-- Products -->
        <div class="nav-item">
            <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#productsMenu" role="button" aria-expanded="false">
                <i class="bi bi-box-seam me-2"></i> Products
            </a>
            <div class="collapse ps-4" id="productsMenu">
                <a href="./Common/Sidebar Items/Product add.html" class="nav-link">Add</a>
                <a href="./Common/Sidebar Items/Product view.html" class="nav-link">View</a>
            </div>
        </div>

        <!-- Orders -->
        <div class="nav-item">
            <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#ordersMenu" role="button" aria-expanded="false">
                <i class="bi bi-card-checklist me-2"></i> Orders
            </a>
            <div class="collapse ps-4" id="ordersMenu">
                <a href="./Common/Sidebar Items/orderview.html" class="nav-link">View</a>
            </div>
        </div>

        <!-- Workers -->
        <div class="nav-item">
            <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#customersMenu" role="button" aria-expanded="false">
                <i class="bi bi-people me-2"></i> Workers
            </a>
            <div class="collapse ps-4" id="customersMenu">
                <a href="./Common/Sidebar Items/workeradd.html" class="nav-link">Add</a>
                <a href="./Common/Sidebar Items/workerview.html" class="nav-link">View</a>
            </div>
        </div>

        <!-- Static Links -->
        <a href="./Common/Sidebar Items/report.html" class="nav-link">
            <i class="bi bi-bar-chart-line me-2"></i> Reports
        </a>
        <a href="./Common/Sidebar Items/discount.html" class="nav-link">
            <i class="bi bi-tags me-2"></i> Discounts
        </a>

        <!-- Logout -->
        <button type="button" class="btn nav-link text-light d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </button>

        <div class="mt-auto text-center pt-3 border-top mb-4">
            <h6 class="fw-bold text-light">Admin Logged In</h6>
            <hr class="thm" />
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>


</html>