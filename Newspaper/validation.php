<?php
session_start();    
if(!empty($_POST)){
    $username=$_POST['username'];
    $password=$_POST['password'];
    if($username=="ram" && $password== "ram123"){
        $_SESSION['username']='username';
        header('Location:welcome.php');

}else{
    $_SESSION['error']='Invalid access';
    header('Location:index.php');
    }
}
