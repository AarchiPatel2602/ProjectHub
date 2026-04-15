<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $folder = 'project_' . time() . '_' . mt_rand(1000,9999);
    $path = __DIR__ . '/projects/' . $folder;
    if (!is_dir($path)) mkdir($path, 0755, true);

    $sql = "INSERT INTO projects (user_id, name, folder_name, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $name, $folder);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Create Project</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div class="container">
    <div class="form-card">
      <h3>Create New Project</h3>
      <form method="post">
        <label>Project name</label>
        <input type="text" name="name" placeholder="My Project" required>
        <div style="margin-top:12px">
          <button class="btn primary" type="submit">Create</button>
          <a class="btn ghost" href="dashboard.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
