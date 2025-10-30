<?php


$conn= mysqli_connect("localhost", "root", "", "employee_hiring") or die($con);
// Check connection
if (mysqli_connect_errno())
{
 echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>