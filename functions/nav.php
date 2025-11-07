<?php
function getNav() {
    if (isset($_SESSION['user_id'])) {
        return '
        <div class="brand">
                <a href="/">Доска объявлений PHP</a>
        </div>
        <div class="links">
                <a href="/">Главная</a>
                <a href="/about">О сайте</a>
                <a href="/contact">Контакты</a>
        </div>
        <div class="auth-buttons">
            <a href="/ads/create"class="create-btn">Добавить объявление</a>
                <a href="/profile" class="user-btn">' . $_SESSION['username'] . '</a>
                <a href="/logout" class="login-btn">Выйти</a>
        </div>';
    } else {
        return '
        <div class="brand">
            <a href="/">Доска объявлений PHP</a>
        </div>
        <div class="links"><a href="/">Главная</a>
            <a href="/about">О сайте</a>
            <a href="/contact">Контакты</a>
        </div>
            <div class="auth-buttons">
            <a href="/login" class="login-btn">Войти</a>
            <a href="/register" class="register-btn">Регистрация</a>
        </div>';
    }
}
?>