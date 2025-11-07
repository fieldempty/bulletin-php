<?php
function deleteProfile($link) {
    $user_id = $_SESSION['user_id'];
    
    // Удаляем пользователя
    $query = "DELETE FROM users WHERE id = $user_id";
    if (mysqli_query($link, $query)) {
        session_destroy();
        echo "Аккаунт удален";
        header('Location: /');
        exit;
    } else {
        echo "Ошибка при удалении: " . mysqli_error($link);
    }
}
?>