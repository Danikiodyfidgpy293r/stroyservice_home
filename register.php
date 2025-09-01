<?php
 include 'db.php';

 if($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = isset($_POST['role']) && $_POST['role'] == 'admin' ? 'admin' : 'user';

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();
  if($result->num_rows > 0) {
   echo "Данный email уже занят!";
  } else {
       $stmt = $conn->prepare("INSERT INTO users(name, email, password, role) VALUES (?, ?, ?, ?)");
       $stmt->bind_param("ssss", $name, $email, $password, $role);
       if($stmt->execute()) {
         header("Location: login.php");
         exit();
       } else {
           echo "Ошибка: " . $stmt->error;
         }
    }
   $stmt->close();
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
      <h2 class="register__2">Регистрация</h2>
      <form method="POST">
        <label for="name">Имя: </label>
        <input type="text" name="name" id="name" placeholder="Введите своё имя.." required>

        <label for="name">Email: </label>
        <input type="email" name="email" id="email" placeholder="Введите свой email.." required>

        <label for="name">Пароль: </label>
        <input type="password" name="password" id="password" placeholder="Введите свой пароль.." required minlength="8" maxlength="16">

        <button type="submit">Отправить</button>
      </form>
      <p class="register__p">Если вы уже зарегистрированный <a class="register__a" href="login.php">пользователь</a>, то перейдите во вкладку Логин.</p>
      <p class="register__p">Если вы являетесь <a class="register__a" href="admin.php">администратором</a>, то перейдите во вкладку Админа.</p>
    </div>
  </body>
</html>