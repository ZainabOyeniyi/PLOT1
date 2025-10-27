<?php
session_start();

function is_logged_in()
{
    return isset($_SESSION['staff_id']);
}

function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

function current_user()
{
    return [
        'id' => $_SESSION['staff_id'] ?? null,
        'username' => $_SESSION['staff_username'] ?? null,
        'role' => $_SESSION['staff_role'] ?? null,
    ];
}
