<?php
require_once 'functions.php';
require_login();

$user_id = $_SESSION['user_id'];
$project_id = (int)($_GET['project_id'] ?? 0);
$file = trim($_GET['file'] ?? '');

if (!$project_id || !$file) {
    die("Missing project or file.");
}

// Check access
$stmt = $pdo->prepare("
    SELECT p.*, c.id AS coll 
    FROM projects p
    LEFT JOIN collaborations c 
        ON (c.project_id = p.id AND c.user_id = ?)
    WHERE p.id = ? AND (p.user_id = ? OR c.id IS NOT NULL)
");
$stmt->execute([$user_id, $project_id, $user_id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    die("Permission denied.");
}

$folder = $p['folder_name'];
$file_path = __DIR__ . "/projects/$folder/$file";

if (!file_exists($file_path)) {
    die("File not found.");
}

// Display file (opens in browser)
header("Content-Type: " . mime_content_type($file_path));
readfile($file_path);
exit;
