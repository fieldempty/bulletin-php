<div class="ad-detail">
    <h1>{{ title }}</h1>
    <div class="ad-meta">
        <span class="ad-price">{{ price }}</span>
        <span class="ad-category">{{ category_name }}</span>
    </div>
    <div class="ad-description">
        <p>{{ description }}</p>
    </div>
    {{ edit_button }}
    <div class="ad-contact">
        <h3>Контакты:</h3>
        <p>Автор: <a href="/user/{{ user_id }}">{{ username }}</a></p>
        <p>Email: {{ email }}</p>
    </div>
    <div class="ad-footer">
        <span class="ad-date">Опубликовано: {{ created_at }}</span>
    </div>
</div>