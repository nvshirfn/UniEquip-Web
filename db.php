<?php
$user = "if0_42058295"; 
$pass = "kolejboyz123"; 
$host = "sql306.infinityfree.com"; 
$dbname = "if0_42058295_uniequip";

$connect = mysqli_connect($host,$user,$pass,$dbname);

if(isset($connect)) 
		echo("");  
	//connection is established
else
	echo("Connection failed");


?>