<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$logged_user = (int)$_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM projects WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();

if (!$project) die("Project not found.");

$name = $project['name'] ?: "Untitled";
$folder = $project['folder_name'];
$path = __DIR__ . "/projects/" . $folder;

$files = is_dir($path) ? array_values(array_diff(scandir($path), ['.', '..'])) : [];

/* Load collaboration history */
$stmt = $conn->prepare("
    SELECT action, message, created_at 
    FROM collab_history 
    WHERE project_id=? 
    ORDER BY created_at DESC 
    LIMIT 50
");
$stmt->bind_param("i", $id);
$stmt->execute();
$history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="assets/style.css">
    <title><?= htmlspecialchars($name) ?></title>
</head>
<body>
<div class="container">
<div class="card">

<!-- Header with edit/back/leave options -->
<div style="display:flex;justify-content:space-between;align-items:center;">
    <h2><?= htmlspecialchars($name) ?></h2>

    <div>
        <a href="editor.php?id=<?= $id ?>" class="btn ghost">Edit</a>
        <a href="dashboard.php" class="btn ghost">Back</a>

        <!-- SHOW LEAVE BUTTON ONLY IF USER IS NOT THE OWNER -->
        <?php if ((int)$project['user_id'] !== $logged_user): ?>
            <a href="leave_collab.php?project_id=<?= $id ?>" 
               class="btn danger"
               onclick="return confirm('Are you sure you want to leave this collaboration?');">
               Leave Collaboration
            </a>
        <?php endif; ?>
    </div>
</div>

<h3>Files</h3>
<?php if (empty($files)): ?>
    <div class="small">No files.</div>
<?php else: ?>
<ul>
<?php foreach ($files as $f): ?>
    <li>
        <?= htmlspecialchars($f) ?> — 
        <a class="link" href="projects/<?= $folder ?>/<?= $f ?>" target="_blank">Open</a>
    </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<h3 style="margin-top:20px">Collaboration History</h3>
<?php foreach ($history as $h): ?>
    <div class="card" style="margin-top:10px">
        <b><?= htmlspecialchars($h['action']) ?></b><br>
        <span class="small"><?= htmlspecialchars($h['created_at']) ?></span><br>
        <?= nl2br(htmlspecialchars($h['message'])) ?>
    </div>
<?php endforeach; ?>

<a class="btn ghost" href="collab_history.php?project_id=<?= $id ?>">Show Full History</a>

</div>
</div>
</body>
</html>
