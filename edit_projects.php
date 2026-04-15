<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$project_id = $_GET['id'];

// CHECK PERMISSION (owner OR collaborator)
$check = $conn->prepare("
    SELECT * FROM projects 
    WHERE id=? AND (user_id=? OR id IN 
        (SELECT project_id FROM collaborators WHERE user_id=?)
    )
");
$check->execute([$project_id, $user_id, $user_id]);

if ($check->rowCount() == 0) {
    die("Access Denied");
}

$project_base = "projects/$project_id/";
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Project</title>

<!-- Monaco Editor -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs/loader.min.js"></script>

<style>
body { font-family: Arial; margin: 20px; }
#editor { width: 100%; height: 600px; border: 1px solid #ccc; }
</style>
</head>
<body>

<h2>Edit Project</h2>

<form method="GET" id="fileForm">
    <input type="hidden" name="id" value="<?= $project_id ?>">
    <select name="file" onchange="document.getElementById('fileForm').submit()">
        <option value="">Select File</option>

        <?php
        $files = scandir($project_base);

        foreach ($files as $file) {
            if ($file == "." || $file == "..") continue;

            $selected = (isset($_GET['file']) && $_GET['file'] == $file) ? "selected" : "";
            echo "<option $selected value='$file'>$file</option>";
        }
        ?>
    </select>
</form>

<br>

<?php 
if (isset($_GET['file'])) {
    $file = $_GET['file'];
    $path = $project_base . $file;

    if (!file_exists($path)) {
        echo "File not found!";
        exit;
    }

    $content = htmlspecialchars(file_get_contents($path));
    $ext = pathinfo($file, PATHINFO_EXTENSION);
?>

<h3>Editing: <?= $file ?></h3>

<div id="editor"><?= $content ?></div>
<button onclick="saveFile()">Save</button>

<script>
let editor;

require.config({ paths: { 'vs': 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs' } });

require(["vs/editor/editor.main"], function () {
    editor = monaco.editor.create(document.getElementById('editor'), {
        value: `<?= addslashes($content) ?>`,
        language: "<?= $ext ?>",
        theme: "vs-dark"
    });
});

function saveFile() {
    fetch("save_file.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "project_id=<?= $project_id ?>&file=<?= $file ?>&data=" + encodeURIComponent(editor.getValue())
    })
    .then(res => res.text())
    .then(msg => alert(msg));
}
</script>

<?php } ?>

</body>
</html>
