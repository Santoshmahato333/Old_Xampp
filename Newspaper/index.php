<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container{
            width: 100%;
            height: 50%;
        }

    </style>
</head>
<body>
    <blockquote>
        <h1>login page</h1>
        <?php
        if(isset($_SESSION['error'])){
            echo "<p style=' color :red;'>".$_SESSION['error']."</p>";
            unset($_SESSION["error"]);
        }
        ?>
        <div  class="container">
            <form action="validation.php" method="post">
                <label for="username">Username</label>
                <input type="text" name="" required id="username " ><br><br>
                <label for="password">Password</label>
                <input type="password" name="password" required id="password"><br><br>
                <button>Add record</button>
            </form>

        </div>
    </blockquote>
    
</body>
</html>