<?php 
    class Database{
        public $connection;

        function __construct(){
            $localhost = "localhost";
            $name = "root";
            $password = "";
            $database = "oop";
            $this->connection = new mysqli($localhost,$name,$password,$database);
            if($this->connection->error){
                die("Error ".$this->connection->error);
            }
        }
    }

?>