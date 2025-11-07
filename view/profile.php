<div class="simple-form">
    <h2>Профиль пользователя {{ username }}</h2>
    
    <div style="margin-bottom: 20px;">
        <p><strong>ID:</strong> {{ id }}</p>
        <p><strong>Имя пользователя:</strong> {{ username }}</p>
        <p><strong>Email:</strong> {{ email }}</p>
        <p><strong>Дата регистрации:</strong> {{ created_at }}</p>
    </div>
    
    <div class="profile-actions">
        <a href="/change-password" class="profile-form">
            <button type="submit" class="profile-btn btn-change">Сменить пароль</button>
        </a>
        <form method="POST" action="/profile/delete" onsubmit="return confirm('Удалить аккаунт?')" class="profile-form">
            <button type="submit" class="profile-btn btn-delete">Удалить аккаунт</button>
        </form>
    </div>

    <h3 style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px;">Мои объявления ({{ ads_count }})</h3>
    
    <div class="user-ads-list">
        {{ user_ads_content }}
    </div>
</div>