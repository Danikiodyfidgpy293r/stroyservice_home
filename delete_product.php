<?php
 require 'db.php';
 session_start();

 if(!isset($_SESSION['admin'])) {
  header("Location: admin.php");
  exit();
 }

 if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
  $id = (int)$_POST['product_id'];

  $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  header("Location: service_admin.php");
  exit();
 } else {
    echo "Неверный запрос!";
   }
?>