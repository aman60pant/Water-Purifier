<div class="sidebar-menu">
    <h5 class="text-primary mb-4 fw-bold border-bottom pb-2">👤 <?= htmlspecialchars($_SESSION['account_role'] ?? 'Account') ?>
 Panel</h5>
    <ul class="nav flex-column custom-nav">
        <li class="nav-item mb-2 active">
            <a class="nav-link text-dark fw-semibold" href="account_dashboard.php">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <!-- Vender Dropdown -->
        <li class="nav-item mb-2 dropdown">
            <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Vender
            </a>
            <ul class="dropdown-menu ms-3">
            <li><a class="dropdown-item" href="account_vender_payment">Vender Payment</a></li>
                <li><a class="dropdown-item" href="account_vender">Vender Details</a></li>
               
            </ul>
        </li>

        <!-- Salary Dropdown -->
        <li class="nav-item mb-2 dropdown">
            <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                <i class="bi bi-currency-rupee me-2"></i> Salary
            </a>
            <ul class="dropdown-menu ms-3">
            <li><a class="dropdown-item" href="salary_payment.php">Salary Payment</a></li>
                <li><a class="dropdown-item" href="salary_miniadmin_2.php">Salary Details</a></li>
              
            </ul>
        </li>

         <li class="nav-item mb-2 dropdown">
            <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                <i class="bi bi-person-circle me-2"></i> Installment
            </a>
            <ul class="dropdown-menu ms-3">
            <li><a class="dropdown-item" href="account_installment_details">Installment Payment</a></li>
                <li><a class="dropdown-item" href="account_view_installment_payment">Installment Details</a></li>
               
            </ul>

        <!-- <li class="nav-item mb-2">
            <a class="nav-link fw-semibold" href="account_vender_payment">
                <i class="bi bi-wallet2 me-2"></i> Payment
            </a>
        </li> -->

        <li class="nav-item mb-2">
            <a class="nav-link fw-semibold" href="accountant-payment-details">
                <i class="bi bi-people-fill me-2"></i> Accountant Payment Details
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link logout" href="account_logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>
