<?php 
$conn=mysqli_connect('localhost','root','','lab1');
if(!$conn){
    echo"connection failed".mysqli_connect_error();
}
if(!empty($_POST)){
    $name=$_POST['name'];
    $email=$_POST['email'];

    $insertQuery = "INSERT INTO users(name,email) VALUES ('$name', '$email')";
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
</head>
<body>
    <h1>Add users</h1>
    <form action="" method="Post">
        <label for="name">Name</label>
        <input type="name" name="name" id="name" required><br><br>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required><br><br>
        <button submit="submit">Add record</button>
    </form>
    
</body>
</html>