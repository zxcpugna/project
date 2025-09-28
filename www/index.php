<?php
// Параметры подключения к базе данных
$host = 'localhost';
$dbname = 'warpoint';
$username = 'root';
$password = ''; // Убедитесь, что пароль пустой или правильный

try {
    // Подключение к базе данных
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Подготовленный запрос с параметрами
    $stmt = $pdo->prepare("SELECT * FROM content WHERE id=?");
    $stmt->execute([45]); // Передаем значение ID прямо сюда
    $contents = $stmt->fetchAll(PDO::FETCH_ASSOC); // Получаем все подходящие записи

} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная Страничка</title>
    <link rel="icon" sizes="" href="../foto/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/index_menu.css">
</head>
<body>
    <header>
        <h1 class="center-text">WARPOINT</h1>
        <nav class="buttons-cont">
            <a href="teams.php" target="_self" class="player">Команды </a>
            <a href="foto_tournament.php" target="_self" class="player">Фотографии с турниров</a>
            <a href="maps.php" target="_self" class="maps">Карты</a>
            <a href="../admin/admin.php" target="_self" class="house-link">Панель Администратора</a>
        </nav>
    </header>
    <!-- Основное содержимое -->
    <main class="main-section">
        <?php foreach ($contents as $content): ?>
            <div class="pair">
                <!-- Изображения слева -->
                <div class="images-container">
                    <img src="<?php echo $content['image_path']; ?>" alt="Фото" class="foto">
                </div>
            
                <!-- Текст справа -->
                <div class="text-container">
                    <p><?php echo $content['text_content']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
    <footer class="footer-img">
        <img src="../foto/icon_news.png" alt="Лого">
        <p>Автор: Ирек</p>
        <p>Авторские права © 2025</p>
    </footer>
</body>
</html>