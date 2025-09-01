<?php
 require 'db.php';
 session_start();
 
 if(!isset($_SESSION['user_id'])) {
   header("Location: login.php");
   exit();
 }

 $result = $conn->query("SELECT * FROM products");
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
            <li class="li__navigation"><a class="a__navigation" href="#">Сервис</a></li>
            <li class="li__navigation"><a class="a__navigation" href="pay.php">Заказы</a></li>
            <li class="li__navigation"><a class="a__navigation" href="profile.php">Профиль</a></li>
          </ol>
       </header>

       <div class="container">
          <h2 class="content__2">Продукция</h2>
          <div class="card__place">
           
<!-- Уголь -->
<form action="shop.php" method="POST">
  <div class="card">
    <h3 class="name__card">Уголь</h3>
    <video class="video" muted>
      <source src="video/coal_animated.mp4" type="video/mp4">
    </video>
    <p class="description">Поставки коксующегося и энергетического угля на внутренний и зарубежный рынок.</p>
    <p class="description"><strong>10.000</strong> руб.</p>
    <input type="hidden" name="order" value="Уголь">
    <input type="hidden" name="total" value="10000"> <!-- Можно заменить на динамическую цену -->
    <button type="submit" class="btn">Купить</button>
  </div>
</form>

<!-- Коксохимия -->
<form action="shop.php" method="POST">
  <div class="card">
    <h3 class="name__card">Коксохимия</h3>
    <video class="video" muted>
      <source src="video/cocs_animated.mp4" type="video/mp4">
    </video>
    <p class="description">Поставки кокса металлургического и химических продуктов коксования.</p>
    <p class="description"><strong>12.000</strong> руб.</p>
    <input type="hidden" name="order" value="Коксохимия">
    <input type="hidden" name="total" value="12000">
    <button type="submit" class="btn">Купить</button>
  </div>
</form>

<!-- Металлотрейдинг -->
<form action="shop.php" method="POST">
  <div class="card">
    <h3 class="name__card">Металлотрейдинг</h3>
    <video class="video" muted>
      <source src="video/metall_animated.mp4" type="video/mp4">
    </video>
    <p class="description">5000 наименований металлопродукции.</p>
    <p class="description"><strong>15.000</strong> руб.</p>
    <input type="hidden" name="order" value="Металлотрейдинг">
    <input type="hidden" name="total" value="15000">
    <button type="submit" class="btn">Купить</button>
    <a class="btn" id="btn">Подробное описание</a>
  </div>
</form>

<?php while ($row = $result->fetch_assoc()): ?>
<form action="shop.php" method="POST">
  <div class="card">
    <h3 class="name__card"><?= htmlspecialchars($row['name']) ?></h3>
    <video class="video" muted>
      <source src="<?= htmlspecialchars($row['video_path']) ?>" type="video/mp4">
    </video>
    <p class="description"><?= htmlspecialchars($row['description']) ?></p>
    <p class="description"><strong><?= number_format($row['price'], 2, '.', ' ') ?></strong> руб.</p>
    <input type="hidden" name="order" value="<?= htmlspecialchars($row['name']) ?>">
    <input type="hidden" name="total" value="<?= htmlspecialchars($row['price']) ?>">
    <button type="submit" class="btn">Купить</button>
  </div>
</form>
<?php endwhile; ?>



              <div id="MyModel">
                <div class="content_model">
                <span class="close">&cross;</span>
                <h2 class="content__h2">Металлотрейдинг</h2>
                <p class="model__p">АО «Стройсервис» – универсальный поставщик металлопроката. Наша компания реализует широкий ассортимент металлопродукции от ведущих заводов России и СНГ. На складах компании всегда в наличии представлены наиболее востребованные виды металлопроката самых популярных типоразмеров. АО «Стройсервис» - это сеть из пяти оптово-розничных металлоцентров в гг.: Кемерово, Новокузнецк, Белово, Красноярск, Екатеринбург и представительство в г.Москва. Мы внимательно следим за текущей ситуацией на рынке металлопроката, чтобы предложить клиентам одни из самых выгодных цен на нашу продукцию.</p>
                </div>
              </div>

          </div>

       </div>

      <footer>
        <p class="footer__p">&copy;2025 Стройсервис. Все права защищены</p>
        <p class="footer__p">Эл.почта: referent@stroyservis.com</p>
      </footer>
    </div>
 
  <script src="js/model_window.js"></script>
  <script src="js/video.js"></script>
 </body>
</html>