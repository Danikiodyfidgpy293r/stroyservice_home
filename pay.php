<?php
require 'db.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // сохраняем user_id для запросов
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Стройсервис</title> 
  <link rel="stylesheet" href="css/styles.css">
  <link rel="icon" href="#">
</head>
<body>
<div class="content">
  <header>
    <img class="logo" src="img/logo.png" alt="logo">
    <ol class="ol__navigation">
      <li class="li__navigation"><a class="a__navigation" href="home.php">Главная</a></li>
      <li class="li__navigation"><a class="a__navigation" href="service.php">Сервис</a></li>
      <li class="li__navigation"><a class="a__navigation" href="#">Заказы</a></li>
      <li class="li__navigation"><a class="a__navigation" href="profile.php">Профиль</a></li>
    </ol>
  </header>

  <div class="container">
    <h2 class="content__2">Заказы</h2>
    <fieldset>
    <legend>Ваши заказы:</legend>
    <?php
      $stmt = $conn->prepare("SELECT * FROM shopping WHERE user_id = ? AND status = 'pending'");
      $stmt->bind_param("i", $user_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()){
          echo "<div class='shop'>";
          echo "<p class='shop__p'><strong>" . htmlspecialchars($row['order']) . "</strong> (" . htmlspecialchars($row['created_at']) . ")</p>";
          echo "<p class='shop__p'>" . htmlspecialchars($row['total']) . "</p>";

          echo "<a class='a1 shop__a--green' href='approved_order.php?id=" . $row['id'] . "'>Приобрести товар</a> | ";
          echo "<a class='a1 shop__a--red' href='deleted_order.php?id=" . $row['id'] . "'>Убрать заказ</a>"; 
          echo "</div>"; 
        }
      } else {
        echo "Товаров ещё нет для покупок";
      }
    ?>
    </fieldset>

    <h2 class="content__2">История заказов</h2>
    <fieldset>
    <legend>Ваша история покупок:</legend>
    <?php
      $stmt = $conn->prepare("SELECT * FROM shopping WHERE user_id = ? AND status = 'approved' ORDER BY created_at DESC");
      $stmt->bind_param("i", $user_id);
      $stmt->execute();
      $result = $stmt->get_result();

      if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<div class='shop'>";
          echo "<p class='shop__p'><strong>" . htmlspecialchars($row['order']) . "</strong> (" . htmlspecialchars($row['created_at']) . ")</p>";
          echo "<p class='shop__p'>" . htmlspecialchars($row['total']) . "</p>";
          echo "<hr>";
          echo "</div>";
        }
      } else {
        echo "История пуста. Покупок ещё не совершалось";
      }
    ?>
    </fieldset>
  </div>

  <footer>
    <p class="footer__p">&copy;2025 Стройсервис. Все права защищены</p>
    <p class="footer__p">Эл.почта: referent@stroyservis.com</p>
  </footer>
</div>
</body>
</html>
