<?php
$conn=mysqli_connect('localhost','root','','crud');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Search</h1>
    <form action="" method="GET">
        <label for="search"></label>
        <input type="text" name="search" value="<?php if(isset($_GET['search'])) {echo $_GET['search'];}?>" id="search">
        <button type="submit">Search here</button>
    </form>
    <?php
if(isset($_GET['search'])){
    $search=$_GET['search'];
    $query="SELECT * FROM users WHERE CONCAT(name) LIKE '%$search%'";
    $result=mysqli_query($conn,$query);
    $row=mysqli_fetch_assoc($result);
    $count=mysqli_num_rows($result);
    if($count>0){
        
echo "<table width=\"100%\" border=\"1\">
        <thead>
            <tr>
                <th>S.n</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Country</th>
                <th>Image</th>
                <th>Roles</th>   

                
            </tr>
        </thead>
        <tbody>";

    echo "<tr>
            <td>" . $row['uid'] . "</td>
            <td>" . $row['name'] . "</td>
            <td>" . $row['email'] . "</td>
            <td>" . $row['password'] . "</td>
            <td>" . $row['age'] . "</td>
            <td>" . $row['gender'] . "</td>
            <td>" . $row['phone'] . "</td>
            <td>" . $row['country'] . "</td>
            <td><img src=\"uploads/" . $row['images'] . "\" width='80' alt=\"\"></td>

            <td>" . $row['role'] . "</td>
          </tr>";


echo "</tbody>
    </table>";

        
    }else{
        echo "not found";
    }
}
?>

</body>

</html>