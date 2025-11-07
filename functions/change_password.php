<?php
function changePassword($link) {
    $user_id = $_SESSION['user_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Проверяем текущий пароль
    $query = "SELECT password FROM users WHERE id = $user_id";
    $result = mysqli_query($link, $query);
    $user = mysqli_fetch_assoc($result);
    
    if (!password_verify($current_password, $user['password'])) {
        echo "❌ Неверный текущий пароль";
        return;
    }
    
    if ($new_password !== $confirm_password) {
        echo "❌ Новые пароли не совпадают";
        return;
    }
    
    if (strlen($new_password) < 6) {
        echo "❌ Пароль должен быть не менее 6 символов";
        return;
    }
    
    // Обновляем пароль
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $update_query = "UPDATE users SET password = '$new_password_hash' WHERE id = $user_id";
    
    if (mysqli_query($link, $update_query)) {
        echo "✅ Пароль успешно изменен";
    } else {
        echo "❌ Ошибка при смене пароля: " . mysqli_error($link);
    }
}
?>