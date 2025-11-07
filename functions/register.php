<?php
function register($link) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, email, password) VALUES (
        '" . mysqli_real_escape_string($link, $username) . "',
        '" . mysqli_real_escape_string($link, $email) . "',
        '$password_hash'
    )";
    
    if (mysqli_query($link, $query)) {
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Регистрация успешна! Теперь вы можете войти.'
        ];
        header('Location: /login');
        exit;
    } else {
        $_SESSION['flash'] = [
            'type' => 'error', 
            'message' => 'Ошибка регистрации: ' . mysqli_error($link)
        ];
        header('Location: /register');
        exit;
    }
}