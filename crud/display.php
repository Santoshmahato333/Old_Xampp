<?php
$conn = mysqli_connect('localhost', 'root', '', 'crud');
if (!$conn) {
    die("connection failed" . mysqli_connect_error());
}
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
    <h1> user list</h1>
    <table width="100%" border="1">
        <thead>
            <tr>
                <th>S.n</th>
                <th>Name
                    <a href="display.php?order=asc&field=name">A</a>
                    <a href="display.php?order=desc&field=name">D</a>
                </th>
                <th>Email</th>
                <th>Password</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Country</th>
                <th>Image</th>
                <th>Actions</th>
                <th>Roles</th>
                
            </tr>
        </thead>
        <tbody>
            <?php
            
            if(isset($_GET['order'])){
                $order=$_GET['order'];
                $field=$_GET['field'];
                $query="SELECT * FROM users ORDER BY $field $order";
                

            }else{
                $query="SELECT *FROM users";
            } 
            $showdata = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($showdata)) {
            ?>
                <tr>
                    <td><?= $row['uid'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['password'] ?></td>
                    <td><?= $row['age'] ?></td>
                    <td><?= $row['gender'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><?= $row['country']?></td>
                    <td>
                        <?= $row['image'] ?>
                        <img src="upload/<?= $row['image'] ?>" width='80' alt="">
                    </td>
                    <td> 
                        <a href="update.php?uid=<?= $row['uid'] ?>">update</a> 

                        <a href="delete.php?id=<?= $row['uid'] ?> &image=<?= $row['image'] ?>">delete</a>
                    </td>
                    <td><?=$row['role']?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
    

<a href="logout.php">logout</a>

</body>
</html>







