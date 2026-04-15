<?php
require_once __DIR__ . '/config.php';

function is_logged_in(){
    return !empty($_SESSION['user_id']);
}
function require_login(){
    if (!is_logged_in()){
        header('Location: login.php');
        exit;
    }
}
function get_user($id){
    global $pdo;
    $stmt = $pdo->prepare('SELECT id,name,email FROM users WHERE id=?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function sanitize_filename($name){
    return preg_replace('/[^A-Za-z0-9_\\-\\.]/', '_', $name);
}
function rrmdir($dir){
    if (!is_dir($dir)) return;
    $objects = scandir($dir);
    foreach ($objects as $object){
        if ($object=='.' || $object=='..') continue;
        $path = $dir . DIRECTORY_SEPARATOR . $object;
        if (is_dir($path) && !is_link($path)) rrmdir($path); else @unlink($path);
    }
    @rmdir($dir);
}
function log_activity($user_id, $project_id, $action, $details = null){
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO activity_log (user_id, project_id, action, details) VALUES (?,?,?,?)');
    $stmt->execute([$user_id, $project_id, $action, $details]);
}
