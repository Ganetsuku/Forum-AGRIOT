<?php
// helpers.php
function old($key) {
return isset($_POST[$key]) ? htmlspecialchars($_POST[$key]) : '';
}


function is_logged_in() {
return isset($_SESSION['user']);
}


function require_login() {
if (!is_logged_in()) {
header('Location: login.php');
exit;
}
}


function is_admin() {
return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}


function validate_cnpj_by_length($cnpj) {
// remove qualquer não dígito
$digits = preg_replace('/\D/', '', $cnpj);
return strlen($digits) === 14;
}


function esc($str) {
return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}