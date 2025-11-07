<?php
function getProfileData($link) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($link, $query);
    return mysqli_fetch_assoc($result);
}

function getUserByID($link, $user_id) {
    $user_id = (int)$user_id;
    $query = "SELECT id, username, email, created_at FROM users WHERE id = $user_id";
    $result = mysqli_query($link, $query);
    if ($result && mysqli_num_rows($result) > 0 ) {
        return mysqli_fetch_assoc($result);
    }
    return false;
}

function getUserAds($link, $user_id) {
    $user_id = (int)$user_id;
    $query = "SELECT
    ads.id,
    ads.title,
    ads.price,
    ads.created_at,
    ads.category_id,
    categories.name as category_name
    FROM ads
    LEFT JOIN categories ON ads.category_id = categories.id
    WHERE ads.user_id = $user_id
    ORDER BY ads.created_at DESC";

    $result = mysqli_query($link, $query);
    $ads = [];

    while ($row =mysqli_fetch_assoc($result)) {
        $ads[] = $row;
    }
    return $ads;
}