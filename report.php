<?php
require 'config.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("
    SELECT reports.*, users.name, users.role
    FROM reports
    LEFT JOIN users ON reports.user_id = users.id
    WHERE reports.id = ?
");

$stmt->execute([$id]);
$report = $stmt->fetch();

if (!$report) {
    die("Репорт не найден");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($report['title']) ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="forum-container">

<div class="report-item">

    <div class="report-left">
        <div class="user-avatar">
            <?= strtoupper(substr($report['name'] ?? 'A', 0, 1)) ?>
        </div>

        <div class="user-name">
            <?= $report['name'] ?? 'Anonymous' ?>
        </div>
    </div>

    <div class="report-content">
        <h2><?= htmlspecialchars($report['title']) ?></h2>

        <p style="margin-top:1rem;">
            <?= nl2br(htmlspecialchars($report['description'])) ?>
        </p>

        <div class="report-meta" style="margin-top:1rem;">
            <span>📅 <?= $report['created_at'] ?></span>
        </div>
    </div>

</div>

</div>

</body>
</html>
