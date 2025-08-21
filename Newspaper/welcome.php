<?php
session_start();
if(!isset($_SESSION["username"])){

    $_SESSION['error']='Invalid Access';
    header('Location:index.php');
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
    <blockquote>
        <h1>Welcome page <?=$_SESSION['username'];?></h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aperiam, delectus suscipit quidem expedita, minus doloribus ipsa fuga culpa dicta veritatis sapiente sed. Eos mollitia adipisci dolorum dolores quidem possimus numquam.
        Explicabo dolore libero nesciunt laudantium sint at. Quos enim nostrum exercitationem molestiae reprehenderit neque eaque, suscipit mollitia vitae totam error praesentium placeat, vero iste modi est tempore repellendus, magni doloribus.
        Hic nostrum magni dolores velit iure ut illo voluptates nihil, quod autem, ullam perspiciatis. Harum magnam tempora vel nam corrupti aperiam soluta earum, quam rerum dolorum! Ratione minus delectus impedit!
        Quod aliquam dolores minus illum neque, hic cupiditate esse asperiores ut necessitatibus? Aliquid, repellendus. Delectus tempore maxime consequuntur cupiditate culpa perferendis? Ab ducimus incidunt quidem libero necessitatibus veritatis consequuntur dolores.
        Earum, commodi quas ex voluptatem numquam accusantium, ducimus iste aliquid expedita reprehenderit animi ullam architecto perspiciatis! Neque obcaecati eligendi beatae corrupti ex, alias ipsa eos, consequatur in deleniti repellat illo.</p>
        <a href="logout.php">logout</a>
    </blockquote>

    
</body>
</html>