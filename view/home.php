<div class="ads-container">
    <h1>Последние объявления</h1>
    
    <div class="ads-info">
        Страница {{ current_page }} из {{ total_pages }} (всего {{ total_ads }} объявлений)    </div>
    
    <div class="ads-list">
        {{ ads_content }}
    </div>
    
    {{ pagination }}
</div>