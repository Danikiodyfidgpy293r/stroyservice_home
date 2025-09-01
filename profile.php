<?php
 require 'db.php';
 session_start();

 if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
 }
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Стройсервис - Профиль</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="icon" href="#">
  </head> 
  <body>
    <div class="content">
       <header>
          <img class="logo" src="img/logo.png" alt="logo">
          <ol class="ol__navigation">
            <li class="li__navigation"><a class="a__navigation" href="home.php">Главная</a></li>
            <li class="li__navigation"><a class="a__navigation" href="service.php">Сервис</a></li>
            <li class="li__navigation"><a class="a__navigation" href="pay.php">Заказы</a></li>
            <li class="li__navigation"><a class="a__navigation" href="#">Профиль</a></li>
          </ol>
       </header>


       <div class="profile__container">
       <div class="avatar">
       </div>
       <?php
         require 'db.php';
         session_start();

         if(isset($_SESSION['name'])) {
          $name = $_SESSION['name'];
          echo "Добро пожаловать, " . htmlspecialchars($name) . "!";
         } else { 
             echo "Добро пожаловать, гость!";
           }
       ?>
       <a class="nav__a" href="logout.php">Выйти из профиля</a>
       </div>


      <footer>
        <p class="footer__p">&copy;2025 Стройсервис. Все права защищены</p>
        <p class="footer__p">Эл.почта: referent@stroyservis.com</p>
      </footer>
    </div>
  </body>
</html>