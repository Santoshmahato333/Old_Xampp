<?php 
    session_start();
    if(!$_SESSION['is_login']){
        $_SESSION['error']='U need to login first';
        header("Location:login.php");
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
    Welcome
    <a href="logout.php">logout</a>
</body>
</html>