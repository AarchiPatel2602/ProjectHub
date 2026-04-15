<?php
session_start();
require "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit(); }

$input = json_decode(file_get_contents('php://input'), true);
$project_id = (int)($input['project_id'] ?? 0);
$file = basename($input['file'] ?? '');
$content = $input['content'] ?? '';

if (!$project_id || $file === '') { echo json_encode(['success'=>false,'message'=>'Missing']); exit(); }

$stmt = $conn->prepare("SELECT * FROM projects WHERE id=? LIMIT 1");
$stmt->bind_param("i",$project_id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$project) { echo json_encode(['success'=>false,'message'=>'Project not found']); exit(); }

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

$base = realpath(__DIR__ . '/projects/' . $project['folder_name']);
$path = realpath($base . DIRECTORY_SEPARATOR . $file);
if (!$path || strpos($path, $base) !== 0) { echo json_encode(['success'=>false,'message'=>'Invalid']); exit(); }
if (!file_exists($path)) { echo json_encode(['success'=>false,'message'=>'Not found']); exit(); }

// create backup
copy($path, $path . '.bak.' . time());
if (file_put_contents($path, $content) === false) {
    echo json_encode(['success'=>false,'message'=>'Write failed']);
} else {
    echo json_encode(['success'=>true]);
}
