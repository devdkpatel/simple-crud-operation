<?php 
	//error_reporting(0);
	date_default_timezone_set('Asia/Kolkata');
	$host="localhost";

	if($_SERVER['HTTP_HOST'] == "localhost") {	
		$database="crudl";
		$username="root";
		$password="";
	}
	else {	
		$database="123";
		$username="123";
		$password="123";
	}
	
	$con = mysqli_connect($host,$username,$password);
	if (!$con) {
	    die('Could not connect : ' . mysqli_error($con));
	}
	mysqli_select_db($con,$database);
?>
