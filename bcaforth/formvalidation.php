<?php

$errors = [
    'name' => '',
    'email' => '',
    'address'=>''
];

$old= [
    'name' => '',
    'email' => '',
    'address'=>'',
    'gender'=>'',
    'course'=> '',
];

if (!empty($_POST)) {
    foreach ($_POST as $key => $value) {
        if (empty($value)) {
            $errors[$key] = 'This field is required';
        }else{
            $old[$key] = $value;
        }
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
<blockquote>
    <h1>Student Record</h1>
    <hr>
    <form action="" method="post">
        <label for="name">Name:
            <a style="color: red;"><?= $errors['name'] ?></a>
        </label><br>
        <input type="text" name="name" value="<?=$old['name'];?>" id="name"><br> <br>
        <label for="email">Email:
            <a style="color: red;"><?= $errors['email'] ?></a>
        </label><br>
        <input type="email" name="email" value="<?=$old['email'];?>" id="email"><br> <br>
        <label for="address">Address:
            <a style="color: red;"><?= $errors['address'] ?></a>
        </label><br>
        <input type="text" name="address" value="<?=$old['address'];?>" id="address"><br> <br>
        <label >Gender:
        <a style="color: red;"><?= $errors['gender'] ?></a>
        </label>
        <input type="radio" name="gender" value="<?=$old['gender'];?>" id="gender">
        <input type="radio" name="gender" value="<?=$old['gender'];?>" id="gender">
         <label >Course:
         <a style="color: red;"><?= $errors['course'] ?></a>
         </label>
         <input type="checkbox" name="course" value="Html" id="course">
         <input type="checkbox" name="course" value="Css" id="course">
         <input type="checkbox" name="course" value="javaScript" id="course">
         <label ></label>
        <button>Add Record</button>
    </form>
</blockquote>

</body>
</html>