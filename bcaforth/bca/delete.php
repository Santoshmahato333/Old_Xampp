<?php 
$host ="localhost";
$user ="root";
$password ="";
$db="bca";
$conn = mysqli_connect($host,$user,$password,$db);
if(!$conn){
    die("Connection failed: ");
}

$id=$_GET['sid'];

$sql="DELETE FROM students WHERE id=$id";
$result=mysqli_query($conn,$sql);
if($result){
    header("Location: index.php");
}else{
    echo "Error deleting record";;
}