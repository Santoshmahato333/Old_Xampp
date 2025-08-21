<?php 
$host ="localhost";
$user ="root";
$password ="";
$db="bca";
$conn = mysqli_connect($host,$user,$password,$db);
if(!$conn){
    die("Connection failed: ");
}

if(!empty($_POST)){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "INSERT INTO students(name,email,address)
                 VALUES('$name','$email','$address')";
    $result = mysqli_query($conn,$sql);
    if($result){
       header("Location: index.php");
    }else{
        echo "Error adding record: ".mysqli_error($conn);
    }
}


?>

<form action="" method="post">
    <label for="name">Name</label><br>
    <input type="text" name="name" id="name"><br><br>
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email"><br><br>
    <label for="address">Address</label><br>
    <input type="text" name="address" id="address"><br><br>
    <button>Add Record</button>
</form>