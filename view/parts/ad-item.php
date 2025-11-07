<div class="ad-item">
    <div class="ad-header">
        <h3><a href="/ad/{{ id }}">{{ title }}</a></h3>
        <span class="ad-price">{{ price }}</span>
    </div>
    <p class="ad-description">{{ description }}</p>
    <div class="ad-footer">
        <span class="ad-category"><a href="/category/{{ category_id }}">{{ category_name }}</a></span>
        <span class="ad-author">Автор: <a href="/user/{{ user_id }}">{{ username }}</a></span>
        <span class="ad-date">{{ created_at }}</span>
    </div>
    {{ edit_button }}
</div>