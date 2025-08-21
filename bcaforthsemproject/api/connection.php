<?php

$host="localhost";
$user="root";
$password="";
$db="bcaforthsemproject";
 $conn=mysqli_connect($host,$user,$password,$db);
 if(!$conn){
    echo "database connection failed";
 }
?>