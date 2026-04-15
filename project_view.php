<?php
// project_view.php
require_once 'functions.php';
require_login();

$user_id = $_SESSION['user_id'];
$pid = (int)($_GET['pid'] ?? 0);

if (!$pid) die("Missing project id");

// Check permissions
$stmt = $pdo->prepare("
    SELECT p.* FROM projects p
    LEFT JOIN collaborations c 
        ON (c.project_id = p.id 
            AND c.receiver_id = ? 
            AND c.status = 'accepted')
    WHERE p.id = ? AND (p.user_id = ? OR c.id IS NOT NULL)
");
$stmt->execute([$user_id, $pid, $user_id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) die("Permission denied.");

$stmt = $pdo->prepare("SELECT * FROM project_files WHERE project_id = ?");
$stmt->execute([$pid]);
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($p['name']); ?></title>
</head>
<body>

<h1><?php echo htmlspecialchars($p['name']); ?></h1>
<p>Owner user id: <?php echo $p['user_id']; ?></p>

<h3>Files</h3>
<ul>
<?php foreach ($files as $f): ?>
    <li>
        <a href="open_file.php?project_id=<?php echo $pid; ?>&file=<?php echo urlencode($f['file_name']); ?>" 
           target="_blank">
           <?php echo htmlspecialchars($f['file_name']); ?>
        </a>
    </li>
<?php endforeach; ?>
</ul>

</body>
</html>
