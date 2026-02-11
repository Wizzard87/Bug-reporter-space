<?php
require 'config.php';

$stmt = $pdo->query("
    SELECT reports.*, users.name, users.role
    FROM reports
    LEFT JOIN users ON reports.user_id = users.id
    ORDER BY reports.created_at DESC
");

$reports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>LW SPACE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="forum-header">
    <div class="forum-header-left">
        <div class="logo-icon">LW</div>
        <div class="forum-title">LW SPACE</div>
    </div>

    <div class="forum-header-right">
        <a href="#" class="btn btn-secondary">Login</a>
        <a href="#" class="btn btn-primary">Register</a>
    </div>
</header>

<main class="forum-container">

<div class="forum-top-bar">
    <h1 class="forum-page-title">Bug Reports</h1>
    <a href="create_report.php" class="btn btn-primary create-report-btn">
        <span class="plus-icon">+</span>
        Создать баг
    </a>
</div>

<div class="report-list">

<?php foreach ($reports as $report): ?>
<div class="report-item">

    <div class="report-left">
        <div class="user-avatar">
            <?= strtoupper(substr($report['name'] ?? 'A', 0, 1)) ?>
        </div>

        <div class="user-name">
            <?= $report['name'] ?? 'Anonymous' ?>
        </div>

        <?php if ($report['role']): ?>
            <div class="role-badge role-<?= $report['role'] ?>">
                <?= strtoupper($report['role']) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="report-content">
        <div class="report-top">
            <a href="report.php?id=<?= $report['id'] ?>" class="report-title">
                <?= htmlspecialchars($report['title']) ?>
            </a>
        </div>

        <p class="report-text">
            <?= htmlspecialchars(substr($report['description'], 0, 120)) ?>...
        </p>

        <div class="report-meta">
            <span>📅 <?= $report['created_at'] ?></span>
        </div>
    </div>

</div>
<?php endforeach; ?>

</div>
</main>
</body>
</html>
