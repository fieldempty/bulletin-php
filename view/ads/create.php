{{ title: "Добавить объявление" }}

<div class="simple-form">
    <h2>Добавить новое объявление</h2>
    
    <form method="POST" action="/ads/store">
        <div class="form-group">
            <label for="title">Заголовок:</label>
            <input type="text" id="title" name="title" required>
        </div>
        
        <div class="form-group">
            <label for="description">Описание:</label>
            <textarea id="description" name="description" rows="5" required></textarea>
        </div>
        
        <div class="form-group">
            <label>Категория:</label>
            <div class="categories-buttons">
                {{ categories_buttons }}
            </div>
        </div>
        
        <div class="form-group">
            <label for="price">Цена (руб.):</label>
            <input type="number" id="price" name="price" step="0.01" min="0">
        </div>
        
        <button type="submit" class="btn-primary">Добавить объявление</button>
    </form>
</div>