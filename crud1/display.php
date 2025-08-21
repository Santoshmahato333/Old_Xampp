<?php
require_once "db.connection.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Course list here</h1>
    <table width="100%" border="1">
        <thead>
            <tr>
                <th>S.N</th>
                <th>Course_Name:</th>
                <th>Course_price:</th>
                <th>Duration:</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query="SELECT * FROM courses";
            $showdata = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($showdata)) {
            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['course_name'] ?></td>
                    <td>Rs.<?= $row['price'] ?></td>
                    <td><?= $row['duration'] ?>  month</td> 
                    <td>
                        <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
                        <a href="update.php?id=<?= $row['id'] ?>">Update</a>
                    </td>
                    
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>

</html>