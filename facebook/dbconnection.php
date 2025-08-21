<?php
$conn=mysqli_connect('localhost','root','','facebook');
if(!$conn){
    echo "connection failed".mysqli_connect_error();
     }
    else{
        echo "database connect";
    }
    
?>