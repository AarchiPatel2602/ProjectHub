<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: dashboard.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $stmt = $conn->prepare("UPDATE projects SET name = ? WHERE id = ? LIMIT 1");
    $stmt->bind_param("si",$name,$id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}
$stmt = $conn->prepare("SELECT name FROM projects WHERE id = ? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$current = $row['name'] ?? '';
?>
<!doctype html>
<html><head><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div class="container">
    <div class="form-card">
      <h3>Rename Project</h3>
      <form method="post">
        <label>New name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($current); ?>" required>
        <div style="margin-top:12px">
          <button class="btn primary" type="submit">Save</button>
          <a class="btn ghost" href="dashboard.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body></html>
