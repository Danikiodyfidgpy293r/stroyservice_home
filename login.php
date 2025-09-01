<?php
 require 'db.php';
 session_start();

 if($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE name = ?");
  $stmt->bind_param("s", $name);
  $stmt->execute();
  $stmt->store_result();
  $stmt->bind_result($id, $hashed_password, $role);
  if($stmt->num_rows > 0) {
    $stmt->fetch();
    if(password_verify($password, $hashed_password)) {
      $_SESSION['user_id'] = $id;
      $_SESSION['name'] = $name;
      $_SESSION['role'] = $role;
      header("Location: home.php");
      exit();
    }
  } else {
      echo "Данного пользователя не существует!";
    }
  $stmt->close();
  $conn->close();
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
      <h2 class="register__2">Авторизация</h2>
      <form method="POST">
        <label for="name">Имя: </label>
        <input type="text" name="name" id="name" placeholder="Введите своё имя.." required>

        <label for="name">Пароль: </label>
        <input type="password" name="password" id="password" placeholder="Введите свой пароль.." required minlength="8" maxlength="16">

        <button type="submit">Отправить</button>
      </form>
      <p class="register__p">Если вы ещё не ввели свои <a class="register__a" href="register.php">пользователькие данные</a>, то перейдите во вкладку Регистрация.</p>
    </div>
  </body>
</html>