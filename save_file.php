<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: dashboard.php"); exit(); }

$project_id = intval($_POST['project_id'] ?? 0);
$folder = basename($_POST['folder'] ?? '');
$file = basename($_POST['file'] ?? '');
$content = $_POST['content'] ?? '';

if ($project_id <= 0 || !$folder || !$file) {
    $_SESSION['flash_error'] = 'Missing parameters';
    header("Location: dashboard.php"); exit();
}

$path = __DIR__ . '/projects/' . $folder . '/' . $file;
if (!is_dir(dirname($path))) { $_SESSION['flash_error'] = 'Invalid project folder'; header("Location: dashboard.php"); exit(); }

// Save file
file_put_contents($path, $content);
header("Location: editor.php?id={$project_id}&file=" . rawurlencode($file));
exit();
