<?php
function handleRequest($url, $method, $link) {
    if ($method === 'POST') {
        if ($url === '/register') {
            require_once('functions/register.php');
            register($link);
            return true;
        }
        if ($url === '/profile/delete') {
            require_once('functions/delete_profile.php');
            deleteProfile($link);
            return true;
        }
        if ($url === '/login') {
            require_once('functions/login.php');
            login($link);
            return true;
        }
        if ($url === '/change-password') {
            require_once('functions/change_password.php');
            changePassword($link);
            return true;
        }
        if ($url === '/ads/store') {
            require_once('functions/ads.php');
            if (createAd($link, $_POST)) {
                header('Location: /');
                exit;
            }
            return true;
        }
        if (preg_match('#^/ads/update/(\d+)$#', $url, $matches)) {
            $ad_id = $matches[1];
            require_once('functions/ads.php');
            if (updateAd($link, $ad_id, $_POST)) {
                header('Location: /ad/' . $ad_id);
                exit;
            }
            return true;
        }
        if (preg_match('#^/ads/delete/(\d+)$#', $url, $matches)) {
            $ad_id = $matches[1];
            require_once('functions/ads.php');
            if (deleteAd($link, $ad_id)) {
                header('Location: /');
                exit;
            }
            return true;
        }
    }

    if ($url === '/logout') {
        require_once('functions/logout.php');
        logout();
        return true;
    }

    return false;
}
?>