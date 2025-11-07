{{ title: "Смена пароля" }}

<div class="simple-form">
    <h2>Смена пароля</h2>
    
    <form method="POST" action="/change-password">
        <input type="password" name="current_password" placeholder="Текущий пароль" required>
        <input type="password" name="new_password" placeholder="Новый пароль" required>
        <input type="password" name="confirm_password" placeholder="Повторите новый пароль" required>
        <button type="submit">Сменить пароль</button>
    </form>
    
    <p><a href="/profile">← Назад к профилю</a></p>
</div>