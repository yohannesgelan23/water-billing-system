<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

$host = 'localhost';
$db   = 'water_billing';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Handle template save/update
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['template_id'])) {
    $id = intval($_POST['template_id']);
    $subject = trim($_POST['subject']);
    $body = trim($_POST['body']);
    $stmt = $pdo->prepare("UPDATE notification_templates SET subject=?, body=? WHERE id=?");
    $stmt->execute([$subject, $body, $id]);
    $msg = 'Template updated successfully.';
}

// Fetch all templates for the dropdown
$templates = $pdo->query("SELECT * FROM notification_templates ORDER BY name ASC")->fetchAll();

// Load selected template
$current_template = null;
if (isset($_GET['id'])) {
    $tid = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM notification_templates WHERE id=?");
    $stmt->execute([$tid]);
    $current_template = $stmt->fetch();
} elseif (count($templates)) {
    $current_template = $templates[0];
}

// For scheduling
$customers = $pdo->query("SELECT id, fullname, email FROM customers ORDER BY fullname ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notification Template Manager</title>
<style>
    body { font-family: Arial, sans-serif; max-width:900px; margin:auto; padding:18px;}
    .msg { background: #e0ffe0; color:#004d40; padding:12px; border-radius:5px; margin-bottom:12px;}
    .field { margin-bottom:18px; }
    label { font-weight: bold; }
    textarea { width: 100%; height: 120px; }
    select, input[type="text"], input[type="datetime-local"] { width: 100%; padding: 9px; }
    table { width:100%; border-collapse:collapse; margin-top:18px; }
    th, td { border: 1px solid #bbb; padding: 8px;}
    th { background: #004d40; color: white; }
    .btn { padding: 9px 15px; background:#004d40; color:white; border:none; border-radius:4px; cursor:pointer;}
    .btn:hover { background: #00897b; }
</style>
<script>
function changeTemplate(sel) {
    window.location.href = "notification-template-editor.php?id=" + sel.value;
}
</script>
</head>
<body>
<h1>Notification Template Editor & Scheduler</h1>
<?php if ($msg) echo "<div class='msg'>$msg</div>"; ?>

<!-- Template Selector -->
<form method="get" style="margin-bottom: 16px;">
    <label for="template_id">Select Template:</label>
    <select id="template_id" name="id" onchange="changeTemplate(this)">
    <?php foreach($templates as $t): ?>
        <option value="<?php echo $t['id']; ?>" <?php if($current_template && $t['id']==$current_template['id']) echo "selected"; ?>>
            <?php echo htmlspecialchars($t['name']); ?>
        </option>
    <?php endforeach; ?>
    </select>
</form>

<!-- Template Editor -->
<?php if ($current_template): ?>
<h2>Edit Template</h2>
<form method="post">
    <input type="hidden" name="template_id" value="<?php echo $current_template['id']; ?>" />
    <div class="field">
        <label>Subject:</label>
        <input type="text" name="subject" value="<?php echo htmlspecialchars($current_template['subject']); ?>" required>
    </div>
    <div class="field">
        <label>Body (use placeholders: {fullname}, {amount_due}, etc):</label>
        <textarea name="body" required><?php echo htmlspecialchars($current_template['body']); ?></textarea>
    </div>
    <button class="btn" type="submit">Save Changes</button>
</form>
<?php endif; ?>

<hr>

<!-- Notification Scheduler -->
<h2>Schedule Notification</h2>
<form method="post" action="schedule_notification.php">
    <input type="hidden" name="template_id" value="<?php echo $current_template ? $current_template['id'] : ''; ?>">
    <div class="field">
        <label>Recipient:</label>
        <select name="customer_id">
            <option value="">All Customers</option>
            <?php foreach($customers as $c): ?>
            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['fullname']) . " (" . $c['email'] . ")"; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label>Scheduled For:</label>
        <input type="datetime-local" name="scheduled_for" required>
    </div>
    <button class="btn" type="submit">Schedule Notification</button>
</form>

<!-- Instructions -->
<p style="margin-top:25px;">Use placeholders (like <code>{fullname}</code>, <code>{amount_due}</code>) in the body to insert real values for each customer when sending.</p>

</body>
</html>
