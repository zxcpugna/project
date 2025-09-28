<?php
// Параметры подключения к базе данных
$host = 'localhost';
$dbname = 'warpoint';
$username = 'root';
$password = '';

try {
    // Подключение к базе данных
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Подготовленный запрос с параметрами
    $stmt = $pdo->prepare("SELECT text_content, image_path, team_link FROM content WHERE id_team IN (:id3)");
    $stmt->bindValue(':id3', 3, PDO::PARAM_INT); // Предполагается, что ID команды равен 3
    $stmt->execute();

    // Проверяем, были ли получены данные
    $contents = $stmt->fetchAll();
    if (!$contents || empty($contents)) {
        throw new Exception("Данные не найдены.");
    }

} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    exit;
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Команды</title>
    <link rel="icon" sizes="" href="../foto/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/index_menu.css">
</head>
<body>
    <header>
        <h1 class="center-text">WARPOINT</h1>
        <nav class="buttons-cont">
            <a href="index.php" target="_self" class="news">Главное меню</a>
            <a href="foto_tournament.php" target="_self" class="player">Фотографии с турниров</a>
            <a href="maps.php" target="_self" class="maps">Карты</a>
        </nav>
    </header>

    <!-- Основное содержимое -->
    <main class="main-section">
        <?php foreach ($contents as $content): ?>
            <div class="pair">
                <!-- Изображения слева -->
                <div class="images-container">
                    <a href="<?php echo $content['team_link']; ?>" target="_blank">
                        <img src="<?php echo $content['image_path']; ?>" alt="Изображение команды" class="foto">
                    </a>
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