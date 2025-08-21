<?php
require_once "db.connection.php";
if(!empty($_POST)){
    $id = $_POST['id'];
    $course_name=$_POST['course_name'];
    $price=$_POST['price'];
    $duration=$_POST['duration'];

    $updateQuery="UPDATE  courses SET course_name='$course_name',price='$price',duration='$duration' where id=$id ";
    $result=mysqli_query($conn,$updateQuery);
    if($result){
        echo"record updated successfully";
        header("Location:display.php");
    }else{
        echo"user not added there is some error";
    }
}
?>