<?php
 require 'db.php';
 session_start();

 if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
   header("Location: login.php");
   exit();
 }

 if($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $video = $_POST['video_path'];

  $stmt = $conn->prepare("INSERT INTO products (name, description, price, video_path) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssds", $name, $desc, $price, $video);
  $stmt->execute();

  header("Location: service_admin.php");
  exit();
 }
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админ - CMS</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="icon" href="#">
  </head>
  <body>
    <h2 class="content__2">Добавить карточку в service</h2>
    <div class="container">
    <p class="content__p">Выйти из профиля - <a class="content__a" href="logout.php">Выйти</a></p>
    <form method="POST">
     <label for="name">Название товара:</label>
     <input type="text" name="name" id="name" placeholder="Ввести название для продукта" required>

     <label for="description">Описание:</label>
     <textarea name="description" rows="5" cols="30" placeholder="Написать описание для продукта" required></textarea>
     
     <label for="price">Цена:</label>
     <input type="number" step="0.01" name="price" placeholder="Задать цену" required>

     <label for="video_path">Видео для товара:</label>
     <input type="text" name="video_path" placeholder="Путь до видео (например, video/coal_animated.mp4)" required>

     <button class="btn" type="submit">Отправить</button>
    </form> 
    </div>
  </body>
</html>