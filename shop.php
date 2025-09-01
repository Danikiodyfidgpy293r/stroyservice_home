<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['order']) && isset($_POST['total'])) {
        $order = htmlspecialchars(trim($_POST['order']));
        $total = htmlspecialchars(trim($_POST['total']));
        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare("INSERT INTO shopping (user_id, `order`, total, status) VALUES (?, ?, ?, 'pending')");
        if ($stmt) {
            $stmt->bind_param("iss", $user_id, $order, $total);
            $stmt->execute();
            $stmt->close();

            header("Location: pay.php");
            exit();
        } else {
            echo "Ошибка подготовки запроса: " . $conn->error;
        }
    } else {
        echo "Ошибка: не переданы все необходимые данные.";
    }
}
$conn->close();
?>
