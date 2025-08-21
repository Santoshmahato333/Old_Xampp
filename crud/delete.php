<?php

$conn=mysqli_connect('localhost','root','','crud');

if(!$conn){
    die("connection failed" .mysqli_connect_error());
}
$id=$_GET['id'];
$image=$_GET['image'];
$sql= "DELETE  FROM users WHERE uid='$id'";
$result =mysqli_query($conn,$sql);
if($result){
    unlink("uploads/".$image);
    echo "deleted data successfully";
    header("Location:display.php");
} else {
    echo die(mysqli_error($conn));
}
?>





