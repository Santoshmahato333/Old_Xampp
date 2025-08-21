<?php
$conn=mysqli_connect('localhost','root','','crud');

if(!$conn){
    die("connection failed" .mysqli_connect_error());
}

if(!empty($_POST)){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password= $_POST['password'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $country=$_POST['country'];

    if(!empty($_FILES['image']['name'])){
        $image=$_FILES['image']['name'];
        $temp=$_FILES['image']['tmp_name'];
        $path='uploads/';
        move_uploaded_file($temp,$path.$image);
    }else{
        
        $image_sql="SELECT image from users WHERE uid='$id' ";
        $image_result=mysqli_query($conn,$image_sql);
        $image_fetch=mysqli_fetch_assoc($image_result);
        $image=$image_fetch['image'];
    }
    $query= "UPDATE users SET name='$name',email='$email',password='$password',age='$age',gender='$gender',phone='$phone',country='$country',image='$image' where uid=$id";
   
    $Uresult = mysqli_query($conn,$query);
    if ($Uresult) {
        echo "Data updated successfully";
        header("Location:display.php");
    }
    else{
        echo "Error occured";
    }
}
?>