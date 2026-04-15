<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("HTTP/1.1 401 Unauthorized"); exit('Unauthorized'); }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) exit('Missing id');

$stmt = $conn->prepare("SELECT folder_name FROM projects WHERE id = ? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$proj = $stmt->get_result()->fetch_assoc();
if (!$proj) exit('Project not found');

$folder = $proj['folder_name'];
$projectPath = __DIR__ . '/projects/' . $folder;
if (!is_dir($projectPath)) exit('Project folder missing');

$temp = sys_get_temp_dir() . '/' . $folder . '_' . time() . '.zip';
$zip = new ZipArchive();
if ($zip->open($temp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) exit('Failed to create zip');

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($projectPath), RecursiveIteratorIterator::LEAVES_ONLY);
foreach ($files as $file) {
  if (!$file->isDir()) {
    $filePath = $file->getRealPath();
    $rel = substr($filePath, strlen($projectPath) + 1);
    $zip->addFile($filePath, $rel);
  }
}
$zip->close();

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="'.basename($folder).'.zip"');
header('Content-Length: ' . filesize($temp));
readfile($temp);
@unlink($temp);
exit();
