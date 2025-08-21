
<?php
$conn = mysqli_connect('localhost', 'root', '', 'lab1');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT * FROM users"; 
$run = mysqli_query($conn, $query);

if (!$run) {
    die("Query failed: " . mysqli_error($conn));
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
    <table width="80%" border="1">
        <thead>
            <tr>
                <th>Sn.</th>
                <th>Name</th>
                <th>Email</th> 
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $counter = 0;
            while ($user = mysqli_fetch_assoc($run)): 
            ?>
            <tr>
                <td><?= ++$counter ?></td>
                <td><?= $user['name'] ?></td> 
                <td><?= $user['email'] ?></td>
                <td>
                    <a href="views.php?id=<?=$user['id']?>">Add image</a>
                </td>
            </tr>
            <?php
            endwhile;
            ?>
        </tbody>
    </table>
</body>
</html>

