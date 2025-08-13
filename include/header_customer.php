<style>
    /* Default color for the brand name */
    #brandName {
        color: white;
        transition: color 0.3s ease;
    }

    /* Change color when scrolling */
    .scrolled #brandName {
        color: black;
    }

    body {
        overflow-x: hidden;
    }
</style>

<header id="header-part" class="header-2">
    <!--===== NAVBAR START =====-->
    <div class="navigation">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                        <a href="">
                            <?php if (isset($_SESSION['email'])): ?>
                                <!-- Show manager's name if logged in -->
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'manager'): ?>
                                    <h3 class="text-center" id="brandName">Welcome, <?php echo $_SESSION['name']; ?></h3>
                                <?php else: ?>
                                    <!-- Show default brand name if not manager -->
                                    <h3 class="text-center" id="brandName">BEST WATER</h3>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- Show default brand name if not logged in -->
                                <h3 class="text-center" id="brandName">BEST WATER</h3>
                            <?php endif; ?>
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
                                <?php if (!isset($_SESSION['email'])): ?>
                                    <!-- Display these links only if the user is not logged in -->
                                    <li class="nav-item">
                                        <a class="active" href="index">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="about">About Us</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="product">Products</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="contact">Contact Us</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="enquiry">Enquiry</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <ul>
                            <!-- Conditional Login/Logout -->
                            <?php if (isset($_SESSION['email'])): ?>
                                <!-- If the user is logged in, show the welcome message and dropdown -->
                                <li class="nav-item dropdown">
                                    <a href='#' class='nav-link dropdown-toggle btn btn-danger' style='color: white !important; font-weight: 800; font-size: 16px;' href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Welcome, <?php echo $_SESSION['name']; ?>
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'manager'): ?>
                                            <!-- If the user is a manager, show the dashboard option -->
                                            <li><a class="dropdown-item" href="dashboard">Dashboard</a></li>
                                        <?php endif; ?>
                                        <?php
                                        // Get the user's role from session
                                        $role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

                                        // Set the default href based on the user's role
                                        switch ($role) {
                                            case 'Account':
                                                $href = 'account_dashboard.php';
                                                break;
                                            case 'Storekeeper':
                                                $href = 'dashboard.php';
                                                break;
                                            case 'Sales':
                                                $href = 'sales-dashboard.php';
                                                break;
                                            case 'Service':
                                                $href = 'service_mngr_home.php';
                                                break;
                                        
                                            default:
                                                $href = 'dashboard.php'; // Fallback
                                        }
                                        ?>

                                        <!-- <li><a class="dropdown-item" href="<?php echo $href; ?>">Dashboard</a></li> -->
                                        <li><a class="dropdown-item" href="#">Dashboard</a></li>




                                        <a class="dropdown-item" href="logout_customer.php">Logout</a>
                                </li>
                        </ul>
                        </li>
                    <?php else: ?>
                        <!-- If the user is not logged in, show login options -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle login-btn" href="#" id="loginDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Login
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="loginDropdown">
                                <li><a class="dropdown-item" href="customer_login">Customer Login</a></li>
                                <li><a class="dropdown-item" href="manager-portal">Manager Login</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!--===== NAVBAR ENDS =====-->
</header>