<?php
session_start();
require "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']);
    exit();
}
$project_id = (int)($_GET['project_id'] ?? 0);
if (!$project_id) { echo json_encode(['success'=>false,'message'=>'Missing project']); exit(); }

$stmt = $conn->prepare("SELECT * FROM projects WHERE id=? LIMIT 1");
$stmt->bind_param("i",$project_id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$project) { echo json_encode(['success'=>false,'message'=>'Not found']); exit(); }

$user_id = $_SESSION['user_id'];
$allowed = false;
if ((int)$project['user_id'] === (int)$user_id) $allowed = true;
else {
    $r = $conn->query("SHOW TABLES LIKE 'collaborators'");
    if ($r && $r->num_rows) {
        $stmt = $conn->prepare("SELECT 1 FROM collaborators WHERE project_id=? AND user_id=? AND IFNULL(status,'accepted')='accepted' LIMIT 1");
        $stmt->bind_param("ii", $project_id, $user_id);
        $stmt->execute();
        $rr = $stmt->get_result();
        if ($rr && $rr->num_rows) $allowed = true;
        $stmt->close();
    }
}
if (!$allowed) { echo json_encode(['success'=>false,'message'=>'Access denied']); exit(); }

$folder = $project['folder_name'];
$dir = realpath(__DIR__ . '/projects/' . $folder);
if (!$dir || !is_dir($dir)) { echo json_encode(['success'=>false,'message'=>'Folder missing']); exit(); }

$files = [];
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $rel = substr($file->getPathname(), strlen($dir)+1);
    $files[] = str_replace('\\','/',$rel);
}
echo json_encode(['success'=>true,'files'=>$files,'folder'=>$folder]);
