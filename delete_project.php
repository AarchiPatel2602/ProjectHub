<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: dashboard.php"); exit(); }

// Get folder
$stmt = $conn->prepare("SELECT folder_name FROM projects WHERE id = ? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$folder = $row['folder_name'] ?? '';

// Delete DB row (will cascade to collab_requests via FK if defined)
$stmt = $conn->prepare("DELETE FROM projects WHERE id = ? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();

// Delete folder
$path = __DIR__ . '/projects/' . $folder;
if (is_dir($path)) {
  $it = new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
  $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
  foreach ($files as $file) {
    if ($file->isDir()) rmdir($file->getRealPath()); else unlink($file->getRealPath());
  }
  @rmdir($path);
}
header("Location: dashboard.php");
exit();
