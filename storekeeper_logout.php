<?php
session_start();
session_destroy();
header("location:manager-portal?logout=3");
?>