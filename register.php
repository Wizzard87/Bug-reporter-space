<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — BugReporter</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="auth-wrapper">
    <form class="auth-card" method="post">
        <h1 class="auth-title">Регистрация</h1>
        <p class="auth-subtitle">Создай аккаунт для отправки багов</p>

        <div class="form-group">
            <label>Логин</label>
            <input type="text" placeholder="username" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="email@example.com" required>
        </div>

        <div class="form-group">
            <label>Пароль</label>
            <input type="password" placeholder="••••••••" required>
        </div>

        <div class="form-group">
            <label>Повтор пароля</label>
            <input type="password" placeholder="••••••••" required>
        </div>

        <button class="btn btn-primary auth-btn" type="submit">
            Зарегистрироваться
        </button>

        <p class="auth-footer">
            Уже есть аккаунт?
            <a href="#">Войти</a>
        </p>
    </form>
</div>

</body>
</html>
