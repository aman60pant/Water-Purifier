<style>
    #brandName {
        color: white;
        transition: color 0.3s ease;
    }

    .scrolled #brandName {
        color: black;
    }

    body {
        overflow-x: hidden;
    }
</style>

<header id="header-part" class="header-2">
    <div class="navigation">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                        <a href="#">
                            <?php
                            // Default
                            $displayName = "BEST WATER";

                            if (isset($_SESSION['name']) && isset($_SESSION['role'])) {
                                $role = strtolower(trim($_SESSION['role']));
                                $name = htmlspecialchars($_SESSION['name']);

                                switch ($role) {
                                    case 'account':
                                        $displayName = "Welcome, Account Manager";
                                        break;
                                    case 'storekeeper':
                                        $displayName = "Welcome, StoreKeeper";
                                        break;
                                    case 'sales':
                                        $displayName = "Welcome, Sales Manager";
                                        break;
                                    case 'service':
                                        $displayName = "Welcome, Service Manager";
                                        break;
                                    case 'customer':
                                        $displayName = "Welcome, Customer Manager";
                                        break;
                                    default:
                                        $displayName = "Welcome, $name";
                                }
                            }

                            echo '<h3 class="text-center" id="brandName">' . $displayName . '</h3>';
                            ?>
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
                                <!-- You can add navbar items here -->
                            </ul>
                        </div>

                        <ul>
                            <?php if (isset($_SESSION['name']) && isset($_SESSION['role'])):
                                $name = htmlspecialchars($_SESSION['name']);
                                $role = strtolower(trim($_SESSION['role']));

                                switch ($role) {
                                    case 'account':
                                        $dashboardLink = 'account_dashboard.php';
                                        break;
                                    case 'storekeeper':
                                        $dashboardLink = 'dashboard.php';
                                        break;
                                    case 'sales':
                                        $dashboardLink = 'sales-dashboard.php';
                                        break;
                                    case 'service':
                                        $dashboardLink = 'service_mngr_home.php';
                                        break;
                                    case 'customer':
                                        $dashboardLink = 'customer_mngr_home.php';
                                        break;
                                    default:
                                        $dashboardLink = 'dashboard.php';
                                }
                                ?>
                                <li class="nav-item dropdown">
                                    <a href="#" class="nav-link dropdown-toggle btn btn-danger"
                                       style="color: white !important; font-weight: 800; font-size: 16px;"
                                       id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Welcome, <?= $name ?>
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                        <li><a class="dropdown-item" href="<?= $dashboardLink ?>">Dashboard</a></li>
                                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle login-btn" href="#" id="loginDropdown" role="button"
                                       data-bs-toggle="dropdown" aria-expanded="false">
                                        Login
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="loginDropdown">
                                        <li><a class="dropdown-item" href="login">Customer Login</a></li>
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
</header>
