<?php
include 'config.php';

$stmt = $pdo->prepare("SELECT * FROM content");
$stmt->execute();
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Редактор записей</title>
</head>
<body>
    <h1>Список записей</h1>
    <a href="admin_add.php">Добавить новую запись</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Текст</th>
                <th>Изображение</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td><?= $record['id']; ?></td>
                    <td><?= $record['text_content']; ?></td>
                    <td><img src="<?= $record['image_path']; ?>" width="100"/></td>
                    <td>
                        <a href="admin_edit.php?id=<?= $record['id']; ?>">Редактировать</a> |
                        <a href="admin_delete.php?id=<?= $record['id']; ?>" onclick="return confirm('Вы уверены, что хотите удалить запись?')">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>