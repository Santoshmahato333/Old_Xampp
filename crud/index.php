<?php
session_start();
if (!$_SESSION['is_login']) {
    $_SESSION['error'] = 'You need to login first';
    header("Location: login.php");
    exit;
}
if ($_SESSION['role'] != "admin") {
    $_SESSION['adminError'] = 'You need to be an admin first';
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'crud');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!empty($_POST)) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $country = $_POST['country'];
    $imagename = ''; // Initialize an empty string to store image names
    
    // Handle multiple file uploads
    if (!empty($_FILES['image']['name'])) {
        $imagename=$_FILES['image']['name'];
        $tmp=$_FILES['image']['tmp_name'];
        $path="upload/";
        move_uploaded_file($tmp,$path.$imagename);
    }

    $insertQuery = "INSERT INTO users(name, email, password, age, gender, phone, image, country) VALUES ('$name', '$email', '$password', '$age', '$gender', '$phone', '$imagename', '$country')";
    $result = mysqli_query($conn, $insertQuery);

    if ($result) {
        echo "Record added successfully";
        header("Location: display.php");
        exit; // Add this line to prevent further execution of the code after redirection
    } else {
        echo "User not added, there is some error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
<h1>Register New Users</h1>
<div class="design">
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" name="name" required><br><br>
        <label for="email">Email:</label>
        <input type="email" name="email" required><br><br>
        <label for="password">Password:</label>
        <input type="password" name="password" required><br><br>
        <label for="age">Age:</label>
        <input type="text" name="age" required><br><br>
        <label>Gender:</label>
        <label> <input type="radio" name="gender" value="male">Male</label>
        <label><input type="radio" name="gender" value="female">Female</label><br><br>
        <label for="phone">Phone:</label>
        <input type="text" name="phone" required><br><br>
        <div>
            <select name="country" id="country">
                <option>select countries</option>
                <option value="nepal">Nepal</option>
                <option value="india">India</option>
                <option value="china">China</option>
                <option value="USA">USA</option>
            </select>
        </div>
        <label for="image">Images:</label> 
        <input type="file" name="image" ><br><br>
        <button type="submit" name="submit" value="submit">Add record</button>
        <a href="logout.php">Logout</a>
    </form>
</div>
</body>
</html>
