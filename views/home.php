<?php
ob_start();
?>

<style>
    .dashboard-title {
        border-left: 5px solid #c3a35a !important;
    }

    .dashboard-card {
        border: none;
        border-radius: 12px;
        height: 100%;
        transition: all 0.3s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
    }

    .dashboard-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 26px;
    }

    .icon-products {
        background: #e7f1ff;
        color: #0d6efd;
    }

    .icon-customers {
        background: #d1e7dd;
        color: #198754;
    }

    .icon-staffs {
        background: #fff3cd;
        color: #997404;
    }

    .icon-orders {
        background: #f8d7da;
        color: #dc3545;
    }

    .welcome-banner {
        background: linear-gradient(135deg, #B89545, #E0C779);
        color: white;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
    }

    .welcome-banner::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border: 25px solid rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        right: -35px;
        top: -65px;
    }

    .dashboard-btn {
        border-radius: 7px;
        font-weight: 500;
    }
</style>

<!-- Page Heading -->
<div class="card shadow border-0 border-start border-5 mb-4"
     style="border-left-color: #C3A35A !important;">
    <div class="card-body">
        <h2 class="mb-1">Dashboard</h2>
        <p class="text-muted mb-0">
            Welcome to NOIRÉ HOODIE Management System
        </p>
    </div>
</div>

<!-- Welcome Banner -->
<div class="welcome-banner shadow-sm p-4 p-md-5 mb-4">
    <div class="position-relative" style="z-index: 1;">

        <span class="text-white-50 text-uppercase small">
            NOIRÉ HOODIE
        </span>

        <h2 class="fw-bold mt-2 mb-3">
            Welcome Back!
        </h2>

        <p class="mb-4" style="max-width: 600px;">
            Manage your organic cotton hoodie business in one place.
            Access products, customers, staff and orders through
            this dashboard.
        </p>

        <a href="products.php" class="btn btn-light dashboard-btn px-4">
            <i class="bi bi-box-seam me-2"></i>
            Manage Products
        </a>

    </div>
</div>

<!-- Management Menu -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-1">Management Menu</h4>
        <p class="text-muted mb-0">
            Select a section to manage your business.
        </p>
    </div>

    <span class="badge text-dark"
          style="background-color: #D7BD82;">
        <i class="bi bi-grid me-1"></i> 4 Sections
    </span>
</div>

<div class="row g-4 mb-4">

    <!-- Products -->
    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body p-4">

                <div class="dashboard-icon icon-products mb-3">
                    <i class="bi bi-box-seam"></i>
                </div>

                <h5 class="fw-bold">Products</h5>

                <p class="text-muted small mb-4">
                    Manage hoodie products, prices, sizes, colours
                    and stock quantities.
                </p>

                <a href="products.php"
                   class="btn btn-primary dashboard-btn w-100">
                    Manage Products
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Customers -->
    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body p-4">

                <div class="dashboard-icon icon-customers mb-3">
                    <i class="bi bi-people"></i>
                </div>

                <h5 class="fw-bold">Customers</h5>

                <p class="text-muted small mb-4">
                    Register customers and manage their contact
                    details and personal information.
                </p>

                <a href="customers.php"
                   class="btn btn-success dashboard-btn w-100">
                    Manage Customers
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Staffs -->
    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body p-4">

                <div class="dashboard-icon icon-staffs mb-3">
                    <i class="bi bi-person-badge"></i>
                </div>

                <h5 class="fw-bold">Staffs</h5>

                <p class="text-muted small mb-4">
                    Maintain staff records, phone numbers,
                    email addresses and employee information.
                </p>

                <a href="staffs.php"
                   class="btn btn-warning dashboard-btn w-100">
                    Manage Staffs
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>
    </div>

    <!-- Orders -->
    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card shadow-sm">
            <div class="card-body p-4">

                <div class="dashboard-icon icon-orders mb-3">
                    <i class="bi bi-receipt"></i>
                </div>

                <h5 class="fw-bold">Orders</h5>

                <p class="text-muted small mb-4">
                    Create customer orders and access order details
                    and invoices.
                </p>

                <a href="orders.php"
                   class="btn btn-danger dashboard-btn w-100">
                    Manage Orders
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>
    </div>

</div>

<!-- Quick Access -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">

        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-lightning-charge-fill fs-4 me-2"
               style="color: #B89545;"></i>

            <div>
                <h5 class="mb-0">Quick Access</h5>
                <small class="text-muted">
                    Access common management functions.
                </small>
            </div>
        </div>

        <hr>

        <div class="d-flex flex-wrap gap-2">

            <a href="products.php" class="btn btn-outline-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Products
            </a>

            <a href="customers.php" class="btn btn-outline-success">
                <i class="bi bi-person-plus me-1"></i>
                Customers
            </a>

            <a href="staffs.php" class="btn btn-outline-warning">
                <i class="bi bi-person-add me-1"></i>
                Staffs
            </a>

            <a href="orders.php" class="btn btn-outline-danger">
                <i class="bi bi-cart-plus me-1"></i>
                Orders
            </a>

        </div>

    </div>
</div>

<!-- Footer Note -->
<div class="text-center text-muted small py-2">
    <i class="bi bi-shield-check me-1"></i>
    NOIRÉ HOODIE Management System
    &middot;
    <?= date("Y") ?>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
