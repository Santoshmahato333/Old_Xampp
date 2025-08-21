<?php 
$host ="localhost";
$user ="root";
$password ="";
$db="bca";
$conn = mysqli_connect($host,$user,$password,$db);
if(!$conn){
    die("Connection failed: ");
}
$sql="SELECT * FROM students";
$result = mysqli_query($conn,$sql);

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
        <h1>Students List</h1>
        <a href="add.php">Add Students</a>
        <!-- <a href="update.php">Update Students</a> -->
        <hr>
        <table border="1" width="100%">
            <tr>
                <th>S.n</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
            <?php foreach($result as $key=>$student){ ?>
                <tr>
                    <td><?=++$key;?></td>
                    <td><?=$student['name'];?></td>
                    <td><?=$student['email'];?></td>
                    <td><?=$student['address'];?></td>
                    <td>
                        <a href="update.php?sid=<?=$student['id']?>">Edit</a>
                        <a href="delete.php?sid=<?=$student['id']?>">Delete</a>
                    </td>
                </tr>
                <?php } ?>
        </table>
    </blockquote>
</body>
</html>