<?php
ob_start();
if(!$_SESSION['u']){
	header('location:login.php');
	}
include('config/connection.php');
?>
<style>
@media (max-width:500px) {
    .btn1 {
        margin-left: 0px;
    }
}

.navbar {
    height: 60px;
    background: linear-gradient(to right, #007bff, #00c6ff);
    /* Blue Gradient */
}

.navbar .nav-link,
.navbar .dropdown-item {
    transition: 0.3s ease;
}

.navbar .dropdown-menu {
    min-width: 180px;
}

.navbar .dropdown-item:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

#menu-toggle {
    font-size: 1.25rem;
}
</style>
<nav class="navbar navbar-expand-lg navbar-light cstm_nav mb-0">
    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-6">
        <button class="menu_btn" id="menu-toggle"><i class="fa-solid fa-bars"></i></button>
    </div>
    <div class="col-lg-8 index_page">
        <h4 class="tittle mb-0 mt-0">Best-Water Admin</h4>
    </div>
    <div class="d-flex justify-content-end col-lg-2 col-md-9 col-sm-6 col-xs-6">
        <ul class="navbar-nav header-right">
            <li class="nav-item dropdown header-profile ">
                <a class="nav-link d-flex align-items-center" href="#" role="button" data-toggle="dropdown">
                    <i class="fa-solid fa-circle-user text-white w-100 fs-2"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a href="change_password.php" class="dropdown-item ai-icon ">
                        <i class="fa-solid fa-id-badge text-white"></i>
                        <span class="ml-2 text-white">Profile</span>
                    </a>
                    <hr class="bg-white m-0 p-0">
                    <a href="logout.php" class="dropdown-item ai-icon">
                        <i class="fa-solid text-white fa-right-from-bracket"></i>
                        <span class="ml-2 text-white">Logout</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- Menu Toggle Script -->
<script>
$("#menu-toggle").click(function(e) {
    e.preventDefault();
    $("#wrapper").toggleClass("toggleds");
    $("#menu-toggle i").toggleClass("fa-arrow-right");
    $("#menu-toggle i").toggleClass("fa-bars");
});
</script>
<?php
 ob_flush();
 ?>