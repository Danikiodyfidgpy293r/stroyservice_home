<?php
 session_start();

 $adminName = 'admin';
 $adminPass = 'Admin_12345';

 if($_SERVER['REQUEST_METHOD'] == 'POST') {
   $name = $_POST['name'] ?? '';
   $password = $_POST['password'] ?? '';

   if($adminName === $name && $adminPass === $password) {
     $_SESSION['admin'] = true;
     header("Location: admin_cms.php");
     exit();
   } else {
       echo "Неправильно введены данные";
     }
 }
?>

<!DOCTYPE html>
<html lang="ru">
  <head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>Регистрация/Авторизация</title>
     <link rel="stylesheet" href="css/register.css">
  </head>
  <body>
    <div class="container">
      <h2 class="register__2">Авторизация - Админ</h2>
      <form method="POST">
        <label for="name">Имя: </label>
        <input type="text" name="name" id="name" placeholder="Введите своё имя.." required>

        <label for="password">Пароль: </label>
        <input type="password" name="password" id="password" placeholder="Введите свой пароль.." required minlength="8" maxlength="16">

        <button type="submit">Отправить</button>
      </form>
      <p class="register__p">Если вы не являетесь <a class="register__a" href="register.php">администратором</a>, то перейдите во вкладку Регистрация.</p>
    </div>
  </body>
</html>