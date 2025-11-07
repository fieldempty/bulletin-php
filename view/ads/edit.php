<div class="simple-form">
    <h2>Редактировать объявление</h2>
    
    <form method="POST" action="/ads/update/[[ id ]]">
        <div class="form-group">
            <label for="title">Заголовок:</label>
            <input type="text" id="title" name="title" value="[[ title ]]" required>
        </div>
        
        <div class="form-group">
            <label for="description">Описание:</label>
            <textarea id="description" name="description" rows="5" required>[[ description ]]</textarea>
        </div>
        
        <div class="form-group">
            <label>Категория:</label>
            <div class="categories-buttons">
                {{ categories_buttons }}
            </div>
        </div>
        
        <div class="form-group">
            <label for="price">Цена (руб.):</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="[[ price ]]">
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Сохранить изменения</button>
        </div>
    </form>
    <a href="/ad/[[ id ]]" class="btn-cancel">Отмена</a>
    <form method="POST" action="/ads/delete/[[ id ]]" onsubmit="return confirm('Удалить объявление?')" style="margin-top: 20px;">
        <button type="submit" class="btn-delete">Удалить объявление</button>
    </form>
</div>