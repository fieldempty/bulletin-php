{{ title: "Регистрация" }}

<div class="simple-form">
    <h2>Создать аккаунт</h2>
    
    <form method="POST" action="/register">
        <input type="text" name="username" placeholder="Имя пользователя" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <input type="password" name="confirm_password" placeholder="Повторите пароль" required>
        <button type="submit">Зарегистрироваться</button>
    </form>
    
    <p>Уже есть аккаунт? <a href="/login">Войти</a></p>
</div>