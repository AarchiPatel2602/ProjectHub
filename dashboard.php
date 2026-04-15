<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = (int)$_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";

/*
 Show projects ONLY if:
  - user owns the project
  - OR user is an accepted collaborator
*/
$sql = "
  SELECT p.*, 
         CASE WHEN p.user_id = ? THEN 'owner' ELSE 'collaborator' END AS role
  FROM projects p
  LEFT JOIN collaborators c 
        ON c.project_id = p.id 
       AND c.user_id = ?
       AND c.status = 'accepted'
  WHERE p.user_id = ? OR c.user_id = ?
  GROUP BY p.id
  ORDER BY p.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard — ProjectHub</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

<div class="topbar">
    <div class="brand">
        <div class="logo">PH</div>
        <div>
            <div class="h1">ProjectHub</div>
            <div class="small">Welcome, <?= htmlspecialchars($user_name) ?></div>
        </div>
    </div>

    <div class="top-actions">
        <a class="btn primary" href="create_project.php">+ Create Project</a>
        <a class="btn ghost" href="collab_send_form.php">Collaborate</a>
        <a class="btn ghost" href="collab_requests.php">Requests</a>
        <a class="btn ghost" href="logout.php">Logout</a>
    </div>
</div>

<?php if (empty($projects)): ?>
    <div class="form-card">
        <div class="small">No projects yet.</div>
    </div>
<?php else: ?>
    <div class="grid">
    <?php foreach ($projects as $p): ?>
    <div class="card">
        <div style="display:flex;justify-content:space-between">
            <div>
                <div class="project-title"><?= htmlspecialchars($p['name']) ?></div>
                <div class="meta">Folder: <?= htmlspecialchars($p['folder_name']) ?></div>
            </div>
            <span class="badge"><?= $p['role'] == 'owner' ? 'Owner' : 'Collaborator' ?></span>
        </div>

        <div style="margin-top:12px">
            <a class="btn ghost" href="project.php?id=<?= $p['id'] ?>">Open</a>
            <a class="btn primary" href="editor.php?id=<?= $p['id'] ?>">Edit</a>
            <a class="btn ghost" href="upload_files.php?id=<?= $p['id'] ?>">Upload</a>
            <a class="btn ghost" href="download_zip.php?id=<?= $p['id'] ?>">Download ZIP</a>

            <?php if ($p['role'] == 'owner'): ?>
                <a class="btn ghost" href="rename_project.php?id=<?= $p['id'] ?>">Rename</a>
                <a class="btn ghost" onclick="return confirm('Delete project?');"
                   href="delete_project.php?id=<?= $p['id'] ?>">Delete</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="footer">ProjectHub</div>

</div>

</body>
</html>
