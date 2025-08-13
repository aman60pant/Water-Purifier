<div class="sidebar-menu">
    <h5 class="text-primary mb-4 fw-bold border-bottom pb-2">👤 <?= htmlspecialchars($role) ?> Panel</h5>
    <ul class="nav flex-column custom-nav">
        <li class="nav-item mb-2 active">
            <a class="nav-link text-dark fw-semibold" href="office-admin-dashboard">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2 dropdown">
            <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Raw Material
            </a>
            <ul class="dropdown-menu ms-3">
                <li><a class="dropdown-item" href="officeadmin-rmsp">Raw Material Sales Price</a></li>
                <li><a class="dropdown-item" href="officeadmin-view-rmsp">View Raw Material</a></li>


            </ul>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link fw-semibold" href="officeadmin-view-customer">
                <i class="bi bi-wallet2 me-2"></i> Customer Details
            </a>
        </li>

        <!-- Vender Dropdown -->
        <li class="nav-item mb-2 dropdown">
            <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Service
            </a>
            <ul class="dropdown-menu ms-3">
                <li><a class="dropdown-item" href="#">Service Details</a></li>
                <!-- <li><a class="dropdown-item" href="#">Service </a></li> -->

            </ul>
        </li>

        <!-- <li class="nav-item mb-2 dropdown">
            <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Installment
            </a>
            <ul class="dropdown-menu ms-3">
            <li><a class="dropdown-item" href="account_installment_details">Installment Payment</a></li>
                <li><a class="dropdown-item" href="account_view_installment_payment">Installment Details</a></li>
               
            </ul>
        </li> -->

        <!-- Salary Dropdown -->








        <!-- <li class="nav-item mb-2">
            <a class="nav-link fw-semibold" href="#">
                <i class="bi bi-people-fill me-2"></i> Customer
            </a>
        </li> -->

        <li class="nav-item">
            <a class="nav-link logout" href="account_logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>