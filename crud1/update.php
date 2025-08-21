<?php
require_once "db.connection.php";

$id=$_GET['id'];
$sql= "SELECT * FROM courses WHERE id='$id'";
$result =mysqli_query($conn,$sql);
$students = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update page</title>
    
</head>
<body>
<h1>update data</h1>
<form action="edit.php" method="Post">
<label for="course_name">CourseName:</label>
<input type="course_name" name="course_name" value="<?php echo $students['course_name']?>" required><br><br>
<label for="price">Price:</label>
<input type="price" name="price" value="<?php echo $students['price']?>" required><br><br>
<select name ="duration" id="duration">
        <option>select  the month</option>
        <option value="3">3-month</option>
        <option value="6">6-month</option>
        <option value="9">9-month</option>
        <option value="12">12-month</option>
</select><br><br>
<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>"> 
<button type="submit">Update record</button>
</form>
