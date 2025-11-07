<?php
$env_path = __DIR__ . '/.env';
if (file_exists($env_path)) {
    $env_lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($env_lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

$host = isset($_ENV['DB_HOST']) ? $_ENV['DB_HOST'] : 'localhost';
$user = isset($_ENV['DB_USER']) ? $_ENV['DB_USER'] : 'root';
$pass = isset($_ENV['DB_PASS']) ? $_ENV['DB_PASS'] : '';
$name = isset($_ENV['DB_NAME']) ? $_ENV['DB_NAME'] : 'bulletin';

$link = mysqli_connect($host, $user, $pass, $name);

if(!$link) {
    die('    <!DOCTYPE html>
    <html>
    <head>
        <title>Технические работы</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
            .message { max-width: 500px; margin: 0 auto; padding: 30px; background: #f9f9f9; border-radius: 10px; }
        </style>
    </head>
    <body>
        <div class="message">
            <h1>🔧 Ведутся технические работы</h1>
            <p>Сайт временно недоступен. Попробуйте зайти позже.</p>
            
        </div>
    </body>
    </html>');
}

mysqli_query($link, "SET NAMES 'utf8'");
?>