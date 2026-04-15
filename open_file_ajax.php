<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id'])) { http_response_code(401); echo "Unauthorized"; exit(); }

$project_id = (int)($_GET['project_id'] ?? 0);
$file = trim($_GET['file'] ?? '');
if (!$project_id || $file === '') { http_response_code(400); echo "Missing"; exit(); }

$stmt = $conn->prepare("SELECT * FROM projects WHERE id=? LIMIT 1");
$stmt->bind_param("i",$project_id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$project) { http_response_code(404); echo "Project not found"; exit(); }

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
if (!$allowed) { http_response_code(403); echo "Access denied"; exit(); }

$base = realpath(__DIR__ . '/projects/' . $project['folder_name']);
$path = realpath($base . DIRECTORY_SEPARATOR . $file);
if (!$path || strpos($path, $base) !== 0) { http_response_code(400); echo "Invalid"; exit(); }
if (!file_exists($path)) { http_response_code(404); echo "Not found"; exit(); }

echo file_get_contents($path);
