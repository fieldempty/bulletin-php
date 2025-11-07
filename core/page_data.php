<?php
function getPageData($url, $link, $ads_per_page = 30, $page = 1) {
    $page = 1;
    
    if (preg_match('#^/page/(\d+)$#', $url, $matches)) {
        $page = max(1, (int)$matches[1]);
        $url = '/home';
    }
    
    if ($url == '/') $url = '/home';
    $path = 'view' . $url . '.php';
    
    if (preg_match('#^/ads/edit/(\d+)$#', $url, $matches)) {
        $ad_id = $matches[1];
        require_once('functions/ads.php');
        $ad = getAdById($link, $ad_id);
        
        if ($ad && isset($_SESSION['user_id']) && $ad['user_id'] == $_SESSION['user_id']) {
            require_once('functions/ads.php');
            return [
                'content' => file_get_contents('view/ads/edit.php'),
                'title' => 'Редактировать объявление',
                'ad' => $ad,
                'categories' => getCategories($link)
            ];
        } else {
            header('HTTP/1.0 403 Forbidden');
            return [
                'content' => file_get_contents('view/403.php'),
                'title' => 'Доступ запрещен'
            ];
        }
    }
    
    if (!file_exists($path)) {
        if (preg_match('#^/ad/(\d+)$#', $url, $matches)) {
            $ad_id = $matches[1];
            require_once('functions/ads.php');
            $ad = getAdById($link, $ad_id);
            
            if ($ad) {
                return [
                    'content' => file_get_contents('view/ad-single.php'),
                    'title' => htmlspecialchars($ad['title']),
                    'ad' => $ad
                ];
            }
        }
        
        if (preg_match('#^/category/(\d+)$#', $url, $matches)) {
            $category_id = $matches[1];
            require_once('functions/ads.php');
            $ads = getAdsByCategory($link, $category_id);
            $category_name = getCategoryName($link, $category_id);
            
            if ($category_name) {
                return [
                    'content' => file_get_contents('view/category.php'),
                    'title' => 'Категория: ' . htmlspecialchars($category_name),
                    'ads' => $ads,
                    'category_name' => $category_name
                ];
            }
        }
        
        if (preg_match('#^/user/(\d+)$#', $url, $matches)) {
            $user_id = $matches[1];
            require_once('functions/profile.php');
            $user = getUserById($link, $user_id);
            
            if ($user) {
                $user_ads = getUserAds($link, $user_id);
                return [
                    'content' => file_get_contents('view/user-profile.php'),
                    'title' => 'Профиль ' . htmlspecialchars($user['username']),
                    'user' => $user,
                    'user_ads' => $user_ads
                ];
            }
        }
        
        header('HTTP/1.0 404 Not Found');
        return [
            'content' => file_get_contents('view/404.php'),
            'title' => 'Страница не найдена'
        ];
    }

    $content = file_get_contents($path);
    preg_match('/{{ title: "(.+?)" }}/', $content, $match);
    $title = isset($match[1]) ? $match[1] : 'Доска объявлений';
    $content = preg_replace('/{{ title: "(.+?)" }}/', '', $content);

    $data = [
        'content' => $content,
        'title' => $title
    ];

    if ($url === '/home' || $url === '/') {
        require_once('functions/ads.php');
        $data['ads'] = getAds($link, $ads_per_page, $page);
        $data['ads_per_page'] = $ads_per_page;
        $data['total_ads'] = getTotalAdsCount($link);
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($data['total_ads'] / $ads_per_page);
    }

    if ($url === '/profile') {
        require_once('functions/profile.php');
        require_once('functions/ads.php'); 
        $user_data = getProfileData($link);
        $user_ads = getUserAds($link, $_SESSION['user_id']); 
        
        return [
            'content' => file_get_contents('view/profile.php'),
            'title' => 'Мой профиль',
            'user' => $user_data,
            'user_ads' => $user_ads 
        ];
    }

    if ($url === '/ads/create' || preg_match('#^/ads/edit/(\d+)$#', $url)) {
        require_once('functions/ads.php');
        $data['categories'] = getCategories($link);
    }

    return $data;
}
?>