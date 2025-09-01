<?php
 require 'db.php';
 session_start();

 if(isset($_GET['id'])) {
  $id = $_GET['id'];

  $stmt = $conn->prepare("DELETE FROM shopping WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  echo "Товар убран успешно!";
 } else {
     echo "Ошибка ID отправленного товара";
   }
 $conn->close()
?>