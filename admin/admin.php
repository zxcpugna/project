<?php
session_start();

// Предустановленные логин и пароль (без хэширования)
$adminLogin = "админ";
$adminPassword = "123";

// Обработка формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];

    // Проверка логина и пароля (простое сравнение)
    if ($login === $adminLogin && $password === $adminPassword) {
        $_SESSION['admin'] = true; // Устанавливаем сессию
        header("Location: admin_index.php"); // Перенаправляем на рабочую область администратора
        exit();
    } else {
        $error = "Неверный логин или пароль.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="icon" sizes="" href="foto/icon.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <h2>Вход в админ-панель</h2>
        <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <form method="post">
            <label>Логин: <input type="text" name="login" required></label><br>
            <label>Пароль: <input type="password" name="password" required></label><br>
            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>