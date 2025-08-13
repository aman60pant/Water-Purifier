<?php
session_start();
ob_start();
include('admin/config/connection.php');

// Define the expected role for this dashboard
$expected_role = 'StoreKeeper';

// Check if user is logged in, has the correct role, and a valid session token
if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || !isset($_SESSION['session_token']) || strtolower($_SESSION['role']) !== strtolower($expected_role)) {
    session_unset();
    session_destroy();
    header("Location: manager-portal.php?error=unauthorized_access");
    exit();
}

// Load session details
$id = $_SESSION['id'];
$name = $_SESSION['name'] ?? ''; // Changed from shopkeeper_name to name
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$address = $_SESSION['address'];
$image = $_SESSION['image'];
$role = $_SESSION['role']; // Changed from shopkeeper_role to role

// Fetch product data
$query = "
    SELECT pss1.product_name, pss1.total_quantity
    FROM product_stock_store pss1
    INNER JOIN (
        SELECT product_name, MAX(id) AS max_id
        FROM product_stock_store
        GROUP BY product_name
    ) pss2 ON pss1.product_name = pss2.product_name AND pss1.id = pss2.max_id
    ORDER BY pss1.total_quantity ASC;
";
$result = mysqli_query($con, $query);
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="Dashboard - BEST WATER">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard - BEST WATER</title>
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/jquery.nice-number.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/default.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .sidebar-custom {
            background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
            border-right: 2px solid #dee2e6;
            border-radius: 1rem 0 0 1rem;
        }
        .sidebar-menu .custom-nav .nav-link {
            font-weight: 600;
            color: #343a40;
            padding: 10px 15px;
            border-radius: 10px;
            background-color: #ffffff;
        }
        .sidebar-menu .custom-nav .nav-link:hover {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            transform: translateX(5px);
        }
        .sidebar-menu .custom-nav .logout {
            background-color: #ffe8e8;
            color: #dc3545;
        }
        .sidebar-menu .custom-nav .logout:hover {
            background-color: #dc3545;
            color: white;
        }
        .ripple-background {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.15), transparent 70%);
            border-radius: 50%;
            z-index: 0;
            animation: ripple 6s infinite ease-in-out;
        }
        @keyframes ripple {
            0% { transform: scale(0.8); opacity: 0.7; }
            50% { transform: scale(1.2); opacity: 0.3; }
            100% { transform: scale(0.8); opacity: 0.7; }
        }
        #welcomeSection {
            position: relative;
            z-index: 1;
            background: linear-gradient(145deg, #ffffff, #f0f8ff);
        }
        .table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }
        .table th, .table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background-color: #343a40;
            color: white;
        }
        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .table tr:hover {
            background-color: #ddd;
        }
        .table-responsive {
            max-height: 360px;
            overflow-y: auto;
        }
        .search-container {
            display: flex;
            justify-content: flex-end;
        }
        .search-container select {
            padding: 5px 10px;
            width: 200px;
            border-radius: 5px;
        }
        @media screen and (max-width: 768px) {
            #viewRowMaterial table {
                font-size: 12px;
            }
            #viewRowMaterial img {
                width: 40px;
                height: 40px;
            }
        }
        .desc-col {
            width: 150px;
            white-space: normal;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <script>
(function() {
    const sessionId = '<?php echo session_id(); ?>';
    const tabKey = 'active_dashboard_tab';
    const alertShownKey = 'alert_shown_' + sessionId;

    // Check if another tab already claimed the session
    const currentActive = localStorage.getItem(tabKey);

    // If another tab has the session and it’s not this tab
    if (currentActive && currentActive !== sessionId && !sessionStorage.getItem(alertShownKey)) {
        sessionStorage.setItem(alertShownKey, 'true'); // prevent repeat alert in this tab
        alert("❌ Another dashboard tab is already active. Please use only one tab.");
        window.location.href = 'manager-portal.php?error=multiple_tabs';
        return;
    }

    // Mark this tab as the active one
    localStorage.setItem(tabKey, sessionId);

    // Listen for changes (when another tab becomes active)
    window.addEventListener('storage', (event) => {
        if (event.key === tabKey && event.newValue !== sessionId && !sessionStorage.getItem(alertShownKey)) {
            sessionStorage.setItem(alertShownKey, 'true');
            alert("❌ Another dashboard tab has taken over. This one will be closed.");
            window.location.href = 'manager-portal.php?error=multiple_tabs';
        }
    });

    // Cleanup on unload (when tab is closed or refreshed)
    window.addEventListener('beforeunload', () => {
        if (localStorage.getItem(tabKey) === sessionId) {
            localStorage.removeItem(tabKey);
        }
    });
})();
</script>


    <?php include("./include/header_manager.php") ?>

    <section id="page-banner" class="pb-5 bg_cover" style="background-color:black; padding-top: 150px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-content">
                        <?php
                        $formattedRole = ucwords(strtolower($role));
                        ?>
                        <h1 style="color:white; text-align: center;"><?= $formattedRole ?> Manager Login</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: #f0f8ff;">
        <div class="container">
            <div class="row shadow rounded-4 overflow-hidden bg-white" style="min-height: 500px;">
                <!-- SIDEBAR -->
                <?php
                switch (strtolower($role)) {
                    case 'shopkeeper':
                        include('include/shopkeeper_sidebar.php');
                        break;
                    case 'account':
                        include('include/account_sidebar.php');
                        break;
                    default:
                        include('include/sidebar.php');
                        break;
                }
                ?>

                <!-- MAIN -->
                <div class="col-lg-9 col-md-8 p-4">
                    <h3 class="text-center mb-4">Product Status</h3>
                    <div class="search-container">
                        <select id="productDropdown" class="form-select" onchange="filterByDropdown()">
                            <option value="">All products</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= htmlspecialchars($product['product_name']) ?>">
                                    <?= htmlspecialchars($product['product_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Total Quantity</th>
                                </tr>
                            </thead>
                            <tbody id="productTable">
                                <?php foreach ($products as $index => $product): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($product['product_name']) ?></td>
                                        <td><?= htmlspecialchars($product['total_quantity']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    function filterByDropdown() {
        var dropdown = document.getElementById("productDropdown");
        var filter = dropdown.value.toUpperCase();
        var table = document.getElementById("productTable");
        var tr = table.getElementsByTagName("tr");
        for (var i = 0; i < tr.length; i++) {
            var td = tr[i].getElementsByTagName("td")[1];
            if (td) {
                var txtValue = td.textContent || td.innerText;
                tr[i].style.display = (filter === "" || txtValue.toUpperCase() === filter) ? "" : "none";
            }
        }
    }
    </script>

    <?php include("./include/footer.php") ?>
</body>
</html>

<?php ob_flush(); ?>