<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if (isset($_SESSION['user'])) {
        $user_id = $_SESSION['user']['id'];
    } else {
        $user_id = null;
    }

    $stmt = $pdo->prepare("
        INSERT INTO reports (user_id, title, description)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([$user_id, $title, $description]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Создать баг</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="forum-container">
    <h1>Создать баг</h1>

    <form method="POST" class="auth-card">
        <div class="form-group">
            <label>Заголовок</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Описание</label>
            <textarea name="description" rows="6" required></textarea>
        </div>

        <button class="btn btn-primary">Отправить</button>
    </form>
</div>

</body>
</html>
