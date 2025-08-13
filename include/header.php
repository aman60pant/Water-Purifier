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
                  
                          
                              
                                    
                        
                              
                                <!-- Show default brand name if not logged in -->
                                
                                <img src="images/best-water/best-water-logo.png" width="25%">
                              
                          
              
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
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
                                    <a href="product-services">Product Services</a>
                                </li>
                            </ul>
                        </div>
                        <ul>
                            <!-- Conditional Login/Logout -->
                            <?php if (isset($_SESSION['email'])): ?>
                                <!-- If the user is logged in -->
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'manager'): ?>
                                    <!-- If the user is a manager, show the logout button -->
                                    <li class="nav-item">
                                        <a class="nav-link btn btn-danger text-white" href="logout">Logout</a>
                                    </li>
                                <?php else: ?>
                                    <!-- If the user is a customer, show the logout button -->
                                    <li>
                                        <?php
                                        $id = $_SESSION['id'];
                                        $query = "SELECT * FROM `miniadmin_tb` WHERE id='$id'";
                                        $res = mysqli_query($con, $query);
                                        $row = mysqli_fetch_array($res);
                                        $name = $row['name'];
                                        if ($name) {
                                            echo "<a href='#' class='btn btn-danger' style='color: white !important; font-weight: 800; font-size: 16px;'> Welcome " . $name . "</a>";
                                        }
                                        ?>
                                    </li>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- If the user is not logged in, show login options -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link login-btn" href="login" id="loginDropdown" role="button"
                                         aria-expanded="false">
                                        Customer Login 
                                    </a>
                                    <!-- <ul class="dropdown-menu" aria-labelledby="loginDropdown">
                                        <li><a class="dropdown-item" href="login">Customer Login</a></li>
                                        <li><a class="dropdown-item" href="manager-portal">Manager Login</a></li>
                                    </ul> -->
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
