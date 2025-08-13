<?php
session_start();
session_destroy();
header("location:manager-portal.php?logout=3");
?>