<?php
require_once "db.connection.php";
$id=$_GET['id'];
$sql= "DELETE  FROM courses WHERE id='$id'";
$result =mysqli_query($conn,$sql);
if($result){
    echo "deleted data successfully";
    header("Location:display.php");
} else {
    echo die(mysqli_error($conn));
}
?>