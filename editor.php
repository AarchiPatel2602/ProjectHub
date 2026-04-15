<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Missing project id");

$sql = "SELECT * FROM projects WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
if (!$project) die("Project not found");

$name = trim($project['name'] ?? '') ?: 'Untitled Project';
$folder = $project['folder_name'] ?? '';
$dir = __DIR__ . '/projects/' . $folder;
$files = is_dir($dir) ? array_values(array_diff(scandir($dir), ['.','..'])) : [];

$file = isset($_GET['file']) ? basename($_GET['file']) : ($files[0] ?? '');
$content = '';
if ($file && is_file($dir . '/' . $file)) { $content = file_get_contents($dir . '/' . $file); }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit — <?php echo htmlspecialchars($name); ?></title>
<link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div style="display:flex;height:100vh;">
    <aside style="width:260px;padding:12px;background:var(--panel);">
      <div style="font-weight:700;margin-bottom:8px"><?php echo htmlspecialchars($name); ?></div>
      <div class="small">Files</div>
      <div style="margin-top:8px">
        <?php if (empty($files)): ?>
          <div class="small">No files yet. Upload to get started.</div>
        <?php else: foreach ($files as $f): ?>
          <div style="margin-bottom:6px"><a class="link" href="editor.php?id=<?php echo $id; ?>&file=<?php echo rawurlencode($f); ?>"><?php echo htmlspecialchars($f); ?></a></div>
        <?php endforeach; endif; ?>
      </div>
      <div style="margin-top:12px">
        <a class="btn ghost" href="upload_files.php?id=<?php echo $id; ?>">Upload files</a>
        <a class="btn ghost" href="dashboard.php">Dashboard</a>
      </div>
    </aside>

    <main style="flex:1;display:flex;flex-direction:column;">
      <form method="post" action="save_file.php" style="display:flex;flex-direction:column;height:100%">
        <input type="hidden" name="project_id" value="<?php echo $id; ?>">
        <input type="hidden" name="folder" value="<?php echo htmlspecialchars($folder); ?>">
        <input type="hidden" name="file" value="<?php echo htmlspecialchars($file); ?>">

        <textarea name="content" style="flex:1;padding:12px;font-family:monospace;font-size:13px;background:#071423;color:var(--text);border:0"><?php echo htmlspecialchars($content); ?></textarea>

        <div style="padding:10px;background:var(--panel);border-top:1px solid rgba(255,255,255,0.02)">
          <button class="btn primary" type="submit">Save</button>
          <?php if ($file): ?>
            <a class="btn ghost" href="projects/<?php echo rawurlencode($folder); ?>/<?php echo rawurlencode($file); ?>" target="_blank">Open raw</a>
          <?php endif; ?>
        </div>
      </form>
    </main>
  </div>
</body>
</html>
