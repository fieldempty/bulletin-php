<?php 
error_reporting(E_ALL);
ini_set('display_errors', 'on');

$ads_per_page = 10;
session_start();
require_once('link.php');
require_once('core/router.php');
require_once('core/page_data.php');
require_once('core/render.php');

$method = $_SERVER['REQUEST_METHOD'];
$url = $_SERVER['REQUEST_URI'];

$requestHandled = handleRequest($url, $method, $link);

if (!$requestHandled) {
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $pageData = getPageData($url, $link, $ads_per_page, $page);
    echo renderPage($pageData);
}
?>