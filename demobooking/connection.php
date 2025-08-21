<?php

$host = 'localhost';
$db_name = 'house_rental_db';
$username = 'root';
$password = '';

$db = new mysqli($host, $username, $password, $db_name);

if ($db->connect_error) {
  die('Connection failed: ' . $db->connect_error);
}

?>