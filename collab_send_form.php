<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// fetch user's projects for selection
$stmt = $conn->prepare("
    SELECT id, name 
    FROM projects 
    WHERE user_id = ? 
    ORDER BY id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$my_projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="assets/style.css">
    <title>Invite Collaborator</title>
</head>

<body>
<div class="container">
    <div class="form-card">
        <h3>Invite Collaborator</h3>

        <?php if (empty($my_projects)): ?>
            <div class="small" style="color:var(--danger);margin-bottom:12px;">
                You do not have any projects yet.
            </div>
        <?php else: ?>

        <form id="collabForm">
            <label>Project</label>
            <select name="project_id" required>
                <?php foreach ($my_projects as $p): ?>
                    <option value="<?php echo (int)$p['id']; ?>">
                        <?php echo htmlspecialchars($p['name'] ?: "Untitled"); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Recipient Email</label>
            <input type="email" name="email" placeholder="friend@example.com" required>

            <label>Message (optional)</label>
            <textarea name="message" rows="4"></textarea>

            <div style="margin-top:14px;display:flex;gap:8px;">
                <button type="submit" class="btn primary">Send Invite</button>
                <a href="dashboard.php" class="btn ghost">Cancel</a>
            </div>

            <div id="feedback" style="margin-top:14px;font-size:14px;"></div>
        </form>

        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('collabForm')?.addEventListener('submit', async function(e){
    e.preventDefault();

    let feedback = document.getElementById('feedback');
    feedback.innerHTML = "";

    const formData = new FormData(this);

    try {
        const res = await fetch("send_collab.php", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.status === "success") {
            feedback.innerHTML = `<div style="color:var(--accent)">✔ Invitation sent successfully.</div>`;
            this.reset();
        } else {
            feedback.innerHTML = `<div style="color:var(--danger)">✘ ${data.message}</div>`;
        }

    } catch (err) {
        feedback.innerHTML = `<div style="color:var(--danger)">Network error</div>`;
    }
});
</script>

</body>
</html>
