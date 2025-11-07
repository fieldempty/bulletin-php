<?php
require_once('functions/nav.php');

function renderPage($pageData) {
    $layout = file_get_contents('layout.php');
    $content = $pageData['content'];

    $nav = getNav(); 
    $header = file_get_contents('view/parts/header.php');
    $footer = file_get_contents('view/parts/footer.php');
    $title = $pageData['title'];

    $flash_html = '';
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        $flash_html = '
        <div class="flash-message flash-' . $flash['type'] . '">
            ' . htmlspecialchars($flash['message']) . '
            <button class="flash-close" onclick="this.parentElement.remove()">×</button>
        </div>';
        unset($_SESSION['flash']);
    }

    if(isset($pageData['user'])) {
        $user = $pageData['user'];
        $content = str_replace('{{ username }}', $user['username'], $content);
        $content = str_replace('{{ id }}', $user['id'], $content);
        $content = str_replace('{{ email }}', $user['email'], $content);
        $content = str_replace('{{ created_at }}', $user['created_at'], $content);
    }

    if(isset($pageData['ad'])) {
        $ad = $pageData['ad'];
        $content = str_replace('[[ title ]]', htmlspecialchars($ad['title']), $content);
        $content = str_replace('[[ description ]]', htmlspecialchars($ad['description']), $content);
        $content = str_replace('[[ price ]]', $ad['price'], $content);
        $content = str_replace('[[ id ]]', $ad['id'], $content);
    }

    if(isset($pageData['user_ads'])) {
        $user_ads_html = '';
        $ads_count = count($pageData['user_ads']);
        foreach($pageData['user_ads'] as $ad) {
            $ad_item = file_get_contents('view/parts/user-ad-item.php');
            $ad_item = str_replace('{{ id }}', $ad['id'], $ad_item);
            $ad_item = str_replace('{{ category_id }}', $ad['category_id'], $ad_item); 
            $ad_item = str_replace('{{ title }}', htmlspecialchars($ad['title']), $ad_item);
            $ad_item = str_replace('{{ price }}', $ad['price'] ? number_format($ad['price'], 0, '', ' ') . ' ₽' : 'Не указано', $ad_item);
            $ad_item = str_replace('{{ category_name }}', htmlspecialchars($ad['category_name']), $ad_item);
            $ad_item = str_replace('{{ created_at }}', date('d.m.Y H:i', strtotime($ad['created_at'])), $ad_item);
            $user_ads_html .= $ad_item;
        }
        
        $content = str_replace('{{ user_ads_content }}', $user_ads_html, $content);
        $content = str_replace('{{ ads_count }}', $ads_count, $content);
    }

    if(isset($pageData['ads'])) {
        $ads_html ='';
        $ads_count = count($pageData['ads']);
        foreach($pageData['ads'] as $ad) {
            $ad_item = file_get_contents('view/parts/ad-item.php');
            $edit_button = '';
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $ad['user_id']) {
                $edit_button = '<div class="ad-actions"><a href="/ads/edit/' . $ad['id'] . '" class="btn-edit">Редактировать</a></div>';
            }
            $ad_item = str_replace('{{ edit_button }}', $edit_button, $ad_item);
            $ad_item = str_replace('{{ id }}', $ad['id'], $ad_item);
            $ad_item = str_replace('{{ user_id }}', $ad['user_id'], $ad_item);
            $ad_item = str_replace('{{ category_id }}', $ad['category_id'], $ad_item); 
            $ad_item = str_replace('{{ title }}', htmlspecialchars($ad['title']), $ad_item);
            $ad_item = str_replace('{{ price }}', $ad['price'] ? number_format($ad['price'], 0, '', ' ') . ' ₽' : 'Цена не указана', $ad_item);
            $ad_item = str_replace('{{ description }}', htmlspecialchars($ad['description']), $ad_item);
            $ad_item = str_replace('{{ category_name }}', htmlspecialchars($ad['category_name']), $ad_item);
            $ad_item = str_replace('{{ username }}', htmlspecialchars($ad['username']), $ad_item);
            $ad_item = str_replace('{{ created_at }}', date('d.m.Y H:i', strtotime($ad['created_at'])), $ad_item);
            $ads_html .= $ad_item;
        }
        $content = str_replace('{{ ads_content }}', $ads_html, $content);
        $content = str_replace('{{ ads_count }}', $ads_count, $content);
        if (isset($pageData['total_ads']) && isset($pageData['current_page']) && isset($pageData['total_pages'])) {
            $content = str_replace('{{ total_ads }}', $pageData['total_ads'], $content);
            $content = str_replace('{{ current_page }}', $pageData['current_page'], $content);
            $content = str_replace('{{ total_pages }}', $pageData['total_pages'], $content);
            $pagination = generatePagination($pageData['current_page'], $pageData['total_pages']);
            $content = str_replace('{{ pagination }}', $pagination, $content);
        }
    }

    if(isset($pageData['category_name'])) {
        $content = str_replace('{{ category_name }}', htmlspecialchars($pageData['category_name']), $content);
    }

    if(isset($pageData['ad'])) {
        $ad = $pageData['ad'];
        $edit_button = '';
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $ad['user_id']) {
            $edit_button = '<div class="ad-actions"><a href="/ads/edit/' . $ad['id'] . '" class="btn-edit">Редактировать</a></div>';
        }
        
        $content = str_replace('{{ edit_button }}', $edit_button, $content);
        $content = str_replace('{{ user_id }}', $ad['user_id'], $content);
        $content = str_replace('{{ title }}', htmlspecialchars($ad['title']), $content);
        $content = str_replace('{{ price }}', $ad['price'] ? number_format($ad['price'], 0, '', ' ') . ' ₽' : 'Цена не указана', $content);
        $content = str_replace('{{ category_name }}', htmlspecialchars($ad['category_name']), $content);
        $content = str_replace('{{ description }}', nl2br(htmlspecialchars($ad['description'])), $content);
        $content = str_replace('{{ username }}', htmlspecialchars($ad['username']), $content);
        $content = str_replace('{{ email }}', htmlspecialchars($ad['email']), $content);
        $content = str_replace('{{ created_at }}', date('d.m.Y H:i', strtotime($ad['created_at'])), $content);
    }

    if(isset($pageData['categories'])) {
        $buttons = '';
        foreach($pageData['categories'] as $category) {
            $checked = '';
            if (isset($pageData['ad']) && $pageData['ad']['category_id'] == $category['id']) {
                $checked = 'checked';
            }
            $buttons .= '
            <label class="category-btn">
                <input type="radio" name="category_id" value="' . $category['id'] . '" ' . $checked . ' required>
                <span>' . htmlspecialchars($category['name']) . '</span>
            </label>';
        }
        $content = str_replace('{{ categories_buttons }}', $buttons, $content);
    }

    $layout = str_replace('{{ content }}', $content, $layout);
    $layout = str_replace('{{ title }}', $title , $layout);
    $layout = str_replace('{{ nav }}', $nav, $layout);
    $layout = str_replace('{{ header }}', $header, $layout);
    $layout = str_replace('{{ footer }}', $footer, $layout);
    $layout = str_replace('{{ flash_messages }}', $flash_html, $layout); 
    
    return $layout;
}

function generatePagination($current_page, $total_pages) {
    if ($total_pages <= 1) return '';
    
    $pagination = '<div class="pagination">';
    
    if ($current_page > 1) {
        if ($current_page == 2) {
            $pagination .= '<a href="/" class="pagination-btn">← Назад</a>';
        } else {
            $pagination .= '<a href="/page/' . ($current_page - 1) . '" class="pagination-btn">← Назад</a>';
        }
    }
    
    $start_page = max(1, $current_page - 2);
    $end_page = min($total_pages, $current_page + 2);
    
    if ($start_page > 1) {
        $pagination .= '<a href="/" class="pagination-btn">1</a>';
        if ($start_page > 2) {
            $pagination .= '<span class="pagination-dots">...</span>';
        }
    }
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        if ($i == 1) {
            if ($current_page == 1) {
                $pagination .= '<span class="pagination-current">1</span>';
            } else {
                $pagination .= '<a href="/" class="pagination-btn">1</a>';
            }
        } else {
            if ($i == $current_page) {
                $pagination .= '<span class="pagination-current">' . $i . '</span>';
            } else {
                $pagination .= '<a href="/page/' . $i . '" class="pagination-btn">' . $i . '</a>';
            }
        }
    }
    
    if ($end_page < $total_pages) {
        if ($end_page < $total_pages - 1) {
            $pagination .= '<span class="pagination-dots">...</span>';
        }
        $pagination .= '<a href="/page/' . $total_pages . '" class="pagination-btn">' . $total_pages . '</a>';
    }
    
    if ($current_page < $total_pages) {
        $pagination .= '<a href="/page/' . ($current_page + 1) . '" class="pagination-btn">Вперед →</a>';
    }
    
    $pagination .= '</div>';
    return $pagination;
}
?>