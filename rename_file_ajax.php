<?php
session_start();
require "config.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit(); }
$input = json_decode(file_get_contents('php://input'), true);
$project_id = (int)($input['project_id'] ?? 0);
$old = basename($input['old'] ?? '');
$new = basename($input['new'] ?? '');
if (!$project_id || $old==='' || $new==='') { echo json_encode(['success'=>false,'message'=>'Missing']); exit(); }

$stmt = $conn->prepare("SELECT * FROM projects WHERE id=? LIMIT 1");
$stmt->bind_param("i",$project_id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$project) { echo json_encode(['success'=>false,'message'=>'Not found']); exit(); }

$user_id = $_SESSION['user_id'];
$allowed = ((int)$project['user_id'] === (int)$user_id);
if (!$allowed) {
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
$oldp = realpath($base . DIRECTORY_SEPARATOR . $old);
$newp = $base . DIRECTORY_SEPARATOR . $new;
if (!$oldp || strpos($oldp, $base) !== 0) { echo json_encode(['success'=>false,'message'=>'Invalid']); exit(); }
if (file_exists($newp)) { echo json_encode(['success'=>false,'message'=>'Target exists']); exit(); }
if (!rename($oldp, $newp)) { echo json_encode(['success'=>false,'message'=>'Rename failed']); exit(); }
echo json_encode(['success'=>true]);
