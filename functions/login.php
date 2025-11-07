<?php
function login($link) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = '" . mysqli_real_escape_string($link, $username) . "'";
    $result = mysqli_query($link, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Вы успешно вошли в систему!'
            ];
            header('Location: /');
            exit;
        }
    }
    
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Неверное имя пользователя или пароль'
    ];
    header('Location: /login');
    exit;
}