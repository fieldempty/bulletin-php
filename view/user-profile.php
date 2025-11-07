<div class="simple-form">
    <h2>Профиль пользователя</h2>
    
    <div style="margin-bottom: 20px;">
        <p><strong>ID:</strong> {{ id }}</p>
        <p><strong>Имя пользователя:</strong> {{ username }}</p>
        <p><strong>Email:</strong> {{ email }}</p>
        <p><strong>Дата регистрации:</strong> {{ created_at }}</p>
    </div>

    <h3>Объявления пользователя ({{ ads_count }})</h3>

    <div class="user-ads-list">
        {{ user_ads_content }}
    </div>

    
    <p><a href="/" class="ad-return">← Назад к объявлениям</a></p>
</div>