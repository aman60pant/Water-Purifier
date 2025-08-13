<?php
// Include database connection
include("admin/config/connection.php");

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];
    $commission = $_POST['commission'];

    // Get the current date
    $current_date = date('Y-m-d');

    // Insert data into the sales-salary table
    $sql = "INSERT INTO `sales-salary` (`managerId`, `ManagerName`, `phone`, `address`, `role`, `Salary`, `commission`, `currentdatesalary`) 
            VALUES ('$id', '$name', '$phone', '$address', '$role', '$salary', '$commission', '$current_date')";

    if (mysqli_query($con, $sql)) {
        // Display an alert and redirect to sales-manager-salary.php
        echo "<script>
                alert('Salary and commission details have been added successfully!');
                window.location.href = 'sales-manager-salary.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}
?>
