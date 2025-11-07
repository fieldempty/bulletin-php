<?php
function getAds($link, $limit = 10, $page = 1) {
    $limit = (int)$limit;
    $offset = ($page - 1) * $limit;
    $query = "SELECT 
        ads.*, 
        users.username,
        categories.name as category_name
        FROM ads 
        LEFT JOIN users ON ads.user_id = users.id 
        LEFT JOIN categories ON ads.category_id = categories.id 
        ORDER BY ads.created_at DESC 
        LIMIT $limit OFFSET $offset";
    
    $result = mysqli_query($link, $query);
    $ads = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $ads[] = $row;
    }
    
    return $ads;
}

function getTotalAdsCount($link) {
    $query = "SELECT COUNT(*) as total FROM ads";
    $result = mysqli_query($link, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getAdById($link, $ad_id) {
    $ad_id = (int)$ad_id;
    $query = "SELECT 
        ads.*, 
        users.username,
        users.email,
        categories.name as category_name
        FROM ads 
        LEFT JOIN users ON ads.user_id = users.id 
        LEFT JOIN categories ON ads.category_id = categories.id 
        WHERE ads.id = $ad_id";
    
    $result = mysqli_query($link, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return false;
}

function getAdsByCategory($link, $category_id) {
    $category_id = (int)$category_id;
    $query = "SELECT
    ads.*,
    users.username,
    categories.name as category_name
    FROM ads
    LEFT JOIN users ON ads.user_id = users.id
    LEFT JOIN categories ON ads.category_id = categories.id
    WHERE ads.category_id = $category_id
    ORDER BY ads.created_at DESC
    ";
    
    $result = mysqli_query($link, $query);
    $ads = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $ads[] = $row;
    }
    return $ads;
}

function getCategoryName($link, $category_id) {
    $category_id = (int)$category_id;
    $query = "SELECT name FROM categories WHERE id = $category_id";
    $result = mysqli_query($link, $query);
    if($result && mysqli_num_rows($result) > 0) {
        $category = mysqli_fetch_assoc($result);
        return $category['name'];
    }
    return false;
}

function getCategories($link) {
    $query = "SELECT id, name FROM categories ORDER BY name";
    $result = mysqli_query($link, $query);
    
    if (!$result) {
        return [];
    }
    
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    
    return $categories;
}

function createAd($link, $data) {
    $title = mysqli_real_escape_string($link, $data['title']);
    $description = mysqli_real_escape_string($link, $data['description']);
    $category_id = (int)$data['category_id'];
    $price = $data['price'] ? (float)$data['price'] : 'NULL';
    $user_id = (int)$_SESSION['user_id'];
    
    $query = "INSERT INTO ads (title, description, category_id, price, user_id) 
              VALUES ('$title', '$description', $category_id, $price, $user_id)";
    
    return mysqli_query($link, $query);
}

function updateAd($link, $ad_id, $data) {
    $ad_id = (int)$ad_id;
    $title = mysqli_real_escape_string($link, $data['title']);
    $description = mysqli_real_escape_string($link, $data['description']);
    $category_id = (int)$data['category_id'];
    $price = $data['price'] ? (float)$data['price'] : 'NULL';
    
    $query = "UPDATE ads SET 
              title = '$title', 
              description = '$description', 
              category_id = $category_id, 
              price = $price 
              WHERE id = $ad_id AND user_id = " . (int)$_SESSION['user_id'];
    
    return mysqli_query($link, $query);
}

function deleteAd($link, $ad_id) {
    $ad_id = (int)$ad_id;
    $query = "DELETE FROM ads WHERE id = $ad_id AND user_id = " . (int)$_SESSION['user_id'];
    return mysqli_query($link, $query);
}