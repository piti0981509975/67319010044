<?php
// inc/functions.php - helper functions
function esc($v){ return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function is_logged_in(){ return !empty($_SESSION['user_id']); }
function current_user(){ return is_logged_in() ? [
    'id'=>$_SESSION['user_id'],
    'role'=>$_SESSION['user_role'],
    'name'=>$_SESSION['user_name']
] : null; }

function require_login(){
    if(!is_logged_in()){
        header('Location: /auth/login.php');
        exit;
    }
}
function require_role($role){
    if(!is_logged_in() || $_SESSION['user_role'] !== $role){
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
?>