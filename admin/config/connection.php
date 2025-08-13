<?php

	// $con=mysqli_connect("localhost:3306","bestroproduct","4?HmDdc2bQiz4qz#","bestroproduct_");
	$con=mysqli_connect("localhost","root","","bestroproduct_");
	if($con)
	{
		//echo "successfull!";
	}
	if ($con->connect_error) 
	{
		die('Connect Error: ' . $con->connect_error);
	}
?>