<?php
$conn = mysqli_connect("localhost", "root", "", "divyagyancollege");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// if (!empty($_POST)) {
//     $username = $_POST["username"];
//     $password = $_POST["password"];
//     if($username=="santosh" && $password=="santosh123"){
//         $_SESSION['username']='username';
//         header('Location:welcome.php');

//      }else{
//     $_SESSION['error']='Invalid access';
//     header('Location:welcome.php');
//     }

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "Successfully inserted data";
    } else {
        echo "Failed in insertion: " . mysqli_error($conn);
    }


// Close the connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Insert data</h1>
    <blockquote>
        <form action="" method="post">
            <label for="username">Username</label>
            <input type="text" name="username" required id="username"><br><br>
            <label for="password">password</label>
            <input type="password" name="password" required id="username"><br><br>
            <button>Add data</button>
        </form>
    </blockquote>
</body>
</html>
