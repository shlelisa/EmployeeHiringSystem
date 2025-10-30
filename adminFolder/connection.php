<?php

$serverName="localhost";
$userName="root";
$password="";
$dbName="employee_hiring";

$conn=mysqli_connect($serverName,$userName,$password,$dbName);

if($conn){
	
}else{
	die("connection failed".mysqli_connect_error());
}

?>