<style>
    #sidebar-wrapper .sidebar-heading {
        padding: 0.875rem 1.25rem;
        font-size: 3.2rem;
        font-weight: 600;
    }

    .list-group-flush .list-group-item {
        border-right: 0;
        border-left: 0;
        border-radius: 0;
    }


    @media (min-width: 768px) {
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -15rem;
            display: none;
        }
    }

    li {
        list-style-type: none;
    }
</style>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<!-- Sidebar -->
<div class="aa dashboard_siderbar" id="sidebar-wrapper" style="width:280px">
    <div class="sidebar-heading heading1">Admin <i class="fa-solid fa-arrow-right-arrow-left"></i> Panel</div>
    <div class="list-group list-group-flush" style="width:100%">
        <li class="top mt-4">
            <a href="home.php" class="list-group-item list-group-item-action bg-light"><i
                    class="fa-solid fa-gauge-simple"></i>Dashboard</a>
        </li>
        <li class="top">
            <a href="#subadmin" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-user-tie"></i>Sub Admin
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="subadmin">
                <li><a class="list-group-item list-group-item-action bg-light" href="add_miniadmin.php"><i
                            class="fa-solid fa-user-pen"></i>Create Sub-Admin</a></li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_miniadmin.php"><i
                            class="fa-solid fa-eye"></i>View Subadmin's</a>
                </li>
            </ul>
        </li>
        <li class="top">
            <a href="#subadmin1" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-user-tie"></i>Salary
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="subadmin1">
                <li><a class="list-group-item list-group-item-action bg-light" href="add_salary.php"><i
                            class="fa-solid fa-user-pen"></i>Add Salary</a></li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_salary.php"><i
                            class="fa-solid fa-eye"></i>View Salary</a>
                </li>
            </ul>
        </li>




        <li class="top">
            <a href="#master" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-comment-dollar"></i>Product
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="master">

                <li><a class="list-group-item list-group-item-action bg-light" href="product-create.php"><i
                            class="fa-solid fa-highlighter"></i>Product Create</a></li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view-product-list.php"><i
                            class="fa-solid fa-highlighter"></i>View Product List</a></li>

            </ul>
        </li>



        <li class="top">
            <a href="#raw-material" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-user-tie"></i>Raw Material
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="raw-material">
                <!-- <li><a class="list-group-item list-group-item-action bg-light" href="add-rawmaterial"><i
                            class="fa-solid fa-user-pen"></i>Create Raw Material</a></li> -->
                <li><a class="list-group-item list-group-item-action bg-light" href="view_row_material"><i
                            class="fa-solid fa-eye"></i>View Raw Material</a>
                </li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_vendor_details"><i
                            class="fa-solid fa-eye"></i>View Vendor Details</a>
            </ul>
        </li>
        <li class="top">
            <a href="#collection" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-user-tie"></i>Account Details
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="collection">
                <!-- <li><a class="list-group-item list-group-item-action bg-light" href="add-rawmaterial"><i
                            class="fa-solid fa-user-pen"></i>Create Raw Material</a></li> -->
                <li><a class="list-group-item list-group-item-action bg-light" href="view_payment_collection"><i
                            class="fa-solid fa-eye"></i>Collection</a>
                </li>

            </ul>
        </li>






        <!-- <li class="top">
            <a href="#webm" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-globe"></i>Website Management
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="webm">
                <li>
                    <a href="#news" data-toggle="collapse" aria-expanded="false"
                        class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                        <span>
                            <i class="fa-solid fa-newspaper"></i>News
                        </span>
                        <div class="open_drop">
                            <i class="fa-solid fa-angle-right"></i>
                        </div>
                    </a>
                    <ul class="collapse list-unstyled" id="news">
                        <li><a class="list-group-item list-group-item-action bg-light" href="add_news.php"><i
                                    class="fa-solid fa-pen-clip"></i>Add News</a></li>
                        <li><a class="list-group-item list-group-item-action bg-light" href="view_news.php"><i
                                    class="fa-solid fa-eye"></i>View News</a>
                        </li>
                    </ul>
                </li>
            </ul>
            <ul class="collapse list-unstyled" id="webm">
                <li>
                    <a href="#gallerycategory" data-toggle="collapse" aria-expanded="false"
                        class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                        <span>
                            <i class="fa-solid fa-hands-clapping"></i>Gallery Category
                        </span>
                        <div class="open_drop">
                            <i class="fa-solid fa-angle-right"></i>
                        </div>
                    </a>
                    <ul class="collapse list-unstyled" id="gallerycategory">
                        <li><a class="list-group-item list-group-item-action bg-light" href="add_category.php"><i
                                    class="fa-solid fa-pen-clip"></i>Add
                                Category</a></li>
                        <li><a class="list-group-item list-group-item-action bg-light" href="view_category.php"><i
                                    class="fa-solid fa-eye"></i>View
                                Category</a></li>
                    </ul>
                </li>
            </ul>
            <ul class="collapse list-unstyled" id="webm">
                <li>
                    <a href="#gallery" data-toggle="collapse" aria-expanded="false"
                        class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                        <span>
                            <i class="fa-solid fa-camera-retro"></i>Gallery
                        </span>
                        <div class="open_drop">
                            <i class="fa-solid fa-angle-right"></i>
                        </div>
                    </a>
                    <ul class="collapse list-unstyled" id="gallery">
                        <li><a class="list-group-item list-group-item-action bg-light" href="add_gallery.php"><i
                                    class="fa-solid fa-pen-clip"></i>Add
                                Gallery</a></li>
                        <li><a class="list-group-item list-group-item-action bg-light" href="view_gallery.php"><i
                                    class="fa-solid fa-eye"></i>View
                                Gallery</a></li>
                    </ul>
                </li>
            </ul>
        </li> -->


        <!-- <li class="top">
            <a href="#attandance" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-clipboard-user"></i>Attandance
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="attandance">
                <li><a class="list-group-item list-group-item-action bg-light" href="attendance_permission.php"><i
                            class="fa-solid fa-filter"></i>Attendance Permission</a>
                </li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_att_permison.php"><i
                            class="fa-solid fa-eye"></i>View
                        Permissions</a></li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_attendance_report.php"><i
                            class="fa-solid fa-file-invoice"></i>Attendance Report</a></li>
            </ul>
        </li> -->
        <!-- <li class="top">
            <a href="#vendors" data-toggle="collapse" aria-expanded="false"
                class="d-flex justify-content-between list-group-item list-group-item-action bg-light">
                <span>
                    <i class="fa-solid fa-clipboard-user"></i>Vendor's Section
                </span>
                <div class="open_drop">
                    <i class="fa-solid fa-angle-right"></i>
                </div>
            </a>
            <ul class="collapse list-unstyled" id="vendors">
                <li><a class="list-group-item list-group-item-action bg-light" href="add_vendor.php"><i
                            class="fa-solid fa-filter"></i>Add Vendor</a>
                </li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_vendor_details.php"><i
                            class="fa-solid fa-file-invoice"></i>View Vendor Details</a></li>
                <li><a class="list-group-item list-group-item-action bg-light" href="add_stock.php"><i
                            class="fa-solid fa-eye"></i>Add
                        Stock</a></li>
                <li><a class="list-group-item list-group-item-action bg-light" href="view_product_stock.php"><i
                            class="fa-solid fa-eye"></i>View
                        Stock</a></li>
            </ul>
        </li> -->

        <li class="top">
            <a href="change_password.php" class="list-group-item list-group-item-action bg-light"><i
                    class="fa-solid fa-key"></i>Change Password</a>
        </li>

        <li class="top">
            <a href="logout.php" class="list-group-item list-group-item-action bg-light"><i
                    class="fa-solid fa-right-from-bracket"></i>Logout</a>
        </li>

    </div>
</div>
<!-- /#sidebar-wrapper -->