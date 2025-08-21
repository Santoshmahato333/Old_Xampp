<?php 
$host ="localhost";
$user ="root";
$password ="";
$db="bca";
$conn = mysqli_connect($host,$user,$password,$db);
if(!$conn){
    die("Connection failed: ");
}
$id=$_GET['sid'];
$sql="SELECT * FROM students WHERE id=$id";
$res = mysqli_query($conn,$sql);
$student = mysqli_fetch_assoc($res);

if(!empty($_POST)){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $sql="UPDATE students SET name='$name', email='$email', address='$address' WHERE id=$id";
    $result = mysqli_query($conn,$sql);
    if($result){
       header("Location: index.php");
    }else{
        echo "Error adding record: ".mysqli_error($conn);
    }
}

?>
<blockquote>
    <h1>Update Record</h1>
    <form action="" method="post">
        <label for="name">Name</label><br>
        <input type="text" name="name" value="<?=$student['name']?>" id="name"><br><br>
        <label for="email">Email</label><br>
        <input type="email" name="email" readonly value="<?=$student['email']?>" id="email"><br><br>
        <label for="address">Address</label><br>
        <input type="text" name="address" value="<?=$student['address']?>" id="address"><br><br>
        <button>Update Record</button>
    </form>

</blockquote>