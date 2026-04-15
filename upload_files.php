<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Missing project id");

$stmt = $conn->prepare("SELECT folder_name FROM projects WHERE id = ? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$proj = $stmt->get_result()->fetch_assoc();
if (!$proj) die("Project not found");
$folder = $proj['folder_name'];
$target = __DIR__ . '/projects/' . $folder . '/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_FILES['files'])) { $_SESSION['flash_error'] = 'No files'; header("Location: upload_files.php?id={$id}"); exit(); }
    foreach ($_FILES['files']['name'] as $i => $name) {
        $tmp = $_FILES['files']['tmp_name'][$i];
        if ($tmp && is_uploaded_file($tmp)) {
            $safe = basename($name);
            move_uploaded_file($tmp, $target . $safe);
        }
    }
    header("Location: dashboard.php");
    exit();
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div class="container">
    <div class="form-card">
      <h3>Upload files</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="file" name="files[]" multiple required>
        <div style="margin-top:12px">
          <button class="btn primary" type="submit">Upload</button>
          <!-- Cancel returns to DASHBOARD per request -->
          <a class="btn ghost" href="dashboard.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body></html>
