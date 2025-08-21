<?php
$conn = mysqli_connect('localhost','root','','divyagyancollege');
iF(!$conn){
    die("Connection Failed".mysqli_connect_error());
}
if(!empty($_POST)){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $sql = "SELECT * FROM users WHERE `username` = '$username' AND `password` = '$password'";
    $res = mysqli_query($conn,$sql);
    if($res->num_rows>0){
        echo "login Successful";
    }
}

?>
<form action="" method="post">
    <label for="username">Username</label>
    <input type="text" name="username" id="username"><br><br>
    <label for="password">Password</label>
    <input type="password" name="password" id="password"><br><br>
    <button type="submit" name="submit">Submit</button>
</form>