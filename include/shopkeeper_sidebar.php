<div class="col-lg-3 col-md-4 p-4 sidebar-custom">
    <div class="sidebar-menu">
        <h5 class="text-primary mb-4 fw-bold border-bottom pb-2">👤<?= htmlspecialchars($_SESSION['shopkeeper_role'] ?? 'Shopkeeper') ?>
 Panel
        </h5>
        <ul class="nav flex-column custom-nav">
            <li class="nav-item active mb-2">
                <a class="nav-link fw-semibold" href="dashboard" id="">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2 dropdown">
                <a class="nav-link fw-semibold dropdown-toggle" href="#" id="rowMaterialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i>Raw Material Product 
                </a>
                <ul class="dropdown-menu" aria-labelledby="rowMaterialDropdown">
                    <li><a class="nav-link fw-semibold" href="add-raw-material-product" id="">
                    <i class="bi bi-speedometer2 me-2"></i>Create Raw Material Product
                </a></li>
                    <li> <a class="nav-link fw-semibold" href="view-raw-material-product" id="">
                    <i class="bi bi-speedometer2 me-2"></i>View Raw Material Product
                </a></li>
                   
                </ul>
            </li>
            <li class="nav-item mb-2 dropdown">
                <a class="nav-link fw-semibold dropdown-toggle" href="#" id="rowMaterialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i>Vendor
                </a>
                <ul class="dropdown-menu" aria-labelledby="rowMaterialDropdown">
                    <li><a class="nav-link fw-semibold" href="create-vendor.php" id="">
                    <i class="bi bi-speedometer2 me-2"></i>Create Vendor
                </a></li>
                    <li> <a class="nav-link fw-semibold" href="view-vendor.php" id="">
                    <i class="bi bi-speedometer2 me-2"></i>View Vendor
                </a></li>
                   
                </ul>
            </li>

            <li class="nav-item mb-2 dropdown">
                <a class="nav-link fw-semibold dropdown-toggle" href="#" id="rowMaterialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i> Raw Material Status
                </a>
                <ul class="dropdown-menu" aria-labelledby="rowMaterialDropdown">
                    <li><a class="dropdown-item" href="buy-raw-material-product" id="">Buy Raw Material Product</a></li>
                    <li><a class="dropdown-item" href="view-buy-raw-material-product" id="">View Buy Raw Material Product</a></li>
                    <li><a class="dropdown-item" href="dispatch-raw-material-product" id="opendispatchRawMaterial">Dispatch Row Material Product</a></li>
                </ul>
            </li>
            <style>
    /* Hover effect for the dropdown */
    .nav-item.dropdown:hover .dropdown-menu {
        display: block;
    }

    /* Initially hide the dropdown */
    .dropdown-menu {
        display: none; /* Hidden by default */
        position: absolute;
        top: 100%; /* Position it directly below the "Row Material" item */
        left: 0; /* Align with the left of the "Row Material" item */
        margin-top: 0;
        z-index: 1000;
        min-width: 100%; /* Ensure the dropdown width is the same as the parent */
    }

    /* Optional: Styling for dropdown items */
    .dropdown-item {
        padding: 8px 16px; /* Adjust padding */
        font-size: 14px; /* Adjust font size */
    }
</style>
            <!-- <li class="nav-item mb-2">
                <a class="nav-link fw-semibold" href="#" id="openRowMaterial">
                    <i class="bi bi-person-circle me-2"></i> Row Material
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-semibold" href="#" id="showRowMaterial">
                    <i class="bi bi-person-circle me-2"></i> View Row Material
                </a>
            </li> -->
            
            <li class="nav-item mb-2">
                <a class="nav-link fw-semibold" href="stock.php" id="">
                    <i class="bi bi-speedometer2 me-2"></i>Store
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link fw-semibold" href="profile" id="">
                    <i class="bi bi-speedometer2 me-2"></i>Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link logout" href="storekeeper_logout.php">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>