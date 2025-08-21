<?php
require_once "db.connection.php";

if(!empty($_POST)){
    $course_name=$_POST['course_name'];
    $price=$_POST['price'];
    $duration=$_POST['duration'];

    $insertQuery="INSERT INTO courses(course_name,price,duration)VALUES('$course_name','$price','$duration')";
    $result=mysqli_query($conn,$insertQuery);
    if($result){
        echo"record added successfully";
        header("Location:display.php");
    }else{
        echo"user not added there is some error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>
<body>
<h1>Choose course here</h1>
<form action="" method="Post">
<label for="course_name">CourseName:</label>
<input type="course_name" name="course_name" required><br><br>
<label for="price">Price:</label>
<input type="price" name="price" required><br><br>
<select name ="duration" id="duration">
        <option>select  the month</option>
        <option value="3">3-month</option>
        <option value="6">6-month</option>
        <option value="9">9-month</option>
        <option value="12">12-month</option>
</select><br><br>
<button>Add record</button>
</form>
</div>