<?php
 $host = 'localhost';
 $name = 'root';
 $password = '';
 $database = 'stroyservice';

 $conn = new mysqli($host, $name, $password, $database);

 if($conn->connect_error) {
  die("Ошибка: " . $conn->connect_error);
 }
?>