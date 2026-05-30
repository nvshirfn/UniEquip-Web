<?php
$user = "root"; 
$pass = ""; 
$host = "localhost"; 
$dbname= "uniequip";

$connect = mysqli_connect($host,$user,$pass,$dbname);

if(isset($connect)) 
		echo("");  
	//connection is established
else
	echo("Connection failed");


?>