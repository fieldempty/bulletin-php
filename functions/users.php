<?php 
//require_once('../link.php');
function registerUser($link, $username, $email, $password) {
    $username = mysqli_real_escape_string($link, $username);
    $email = mysqli_real_escape_string($link, $email);
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO  USERS (username, email, password) VALUES ('$username', '$email', '$password_hash'";
    if (mysqli_query($link, $query)) {
        return true; 
    } else {
        return false;
    }
}

function loginUser($link, $username, $password) {
    $username = mysqli_real_escape_string($link, $username);
    $query = "SELECT * FROM users WHERE username = 'username'";
    $result = mysqli_query($link, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
    }
    return false;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserById($link, $id) {
    $id = (int)$id;
    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($link, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return false;
}

// function getCategories($link) {
//     $query = "SELECT * FROM categories ORDER BY name";
//     $result = mysqli_query($link, $query);
//     $categories = [];
// }