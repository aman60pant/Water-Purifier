<div class="sidebar-menu">
    <h5 class="text-primary mb-4 fw-bold border-bottom pb-2">👤 <?= htmlspecialchars($role) ?> Panel</h5>
    <ul class="nav flex-column custom-nav">
        <li class="nav-item mb-2">
            <a class="nav-link" href="sales-dashboard.php" id="">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <!-- Dropdown for Customer with hover effect -->

        <li class="nav-item mb-2 dropdown">
            <a class="nav-link fw-semibold dropdown-toggle" href="#" id="rowMaterialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Customer
            </a>
            <ul class="dropdown-menu" aria-labelledby="rowMaterialDropdown">
                <li><a class="nav-link fw-semibold" href="create-customer.php" id="">
                        <i class="bi bi-speedometer2 me-2"></i>Create Customer
                    </a></li>
                <li> <a class="nav-link fw-semibold" href="view-customer" id="">
                        <i class="bi bi-speedometer2 me-2"></i>View Customer
                    </a></li>

            </ul>
        </li>
        <li class="nav-item mb-2 dropdown">
            <a class="nav-link fw-semibold dropdown-toggle" href="#" id="rowMaterialDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Installments
            </a>
            <ul class="dropdown-menu" aria-labelledby="rowMaterialDropdown">
                <li><a class="nav-link fw-semibold" href="installment_details.php" id="">
                        <i class="bi bi-speedometer2 me-2"></i>Installment Payments
                    </a></li>
                <li> <a class="nav-link fw-semibold" href="view_installment_payment" id="">
                        <i class="bi bi-speedometer2 me-2"></i>Installment Details
                    </a></li>

            </ul>
        </li>
        <!-- <li class="nav-item mb-2">
            <a class="nav-link" href="sales_profile.php" id="">
                <i class="bi bi-person-circle me-2"></i> Profile
            </a>
        </li> -->
        <li class="nav-item mb-2">
            <a class="nav-link" href="view-salary.php">
                <i class="bi bi-gear-fill me-2"></i> Salary
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="my-customers">
                <i class="bi bi-gear-fill me-2"></i> My Customers
            </a>
        </li>
     
        <li class="nav-item">
            <a class="nav-link logout" href="sales_logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>

<style>
    /* Hover effect for the dropdown */
    .nav-item.dropdown:hover .dropdown-menu {
        display: block;
    }

    /* Initially hide the dropdown */
    .dropdown-menu {
        display: none;
        /* Hidden by default */
        position: absolute;
        top: 100%;
        /* Position it directly below the "Row Material" item */
        left: 0;
        /* Align with the left of the "Row Material" item */
        margin-top: 0;
        z-index: 1000;
        min-width: 100%;
        /* Ensure the dropdown width is the same as the parent */
    }

    /* Optional: Styling for dropdown items */
    .dropdown-item {
        padding: 8px 16px;
        /* Adjust padding */
        font-size: 14px;
        /* Adjust font size */
    }
</style>