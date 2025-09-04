<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

$rows = [];
try {
    $stmt = $conn->prepare("SELECT id, type, amount, description, created_at FROM transactions WHERE user_id = ? ORDER BY created_at DESC, id DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (Throwable $e) {
    $err = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction History</title>
<style>
body { font-family: Poppins, sans-serif; background:#0f2027; color:white; margin:0; padding:20px;}
h2 { color:#00eaff; text-align:center; }
.table { width:100%; border-collapse:collapse; margin-top:20px; background:#1b2735; border-radius:12px; overflow:hidden;}
.table th, .table td { padding:12px; border-bottom:1px solid rgba(255,255,255,.08); text-align:left; }
.table th { background:#16202b; }
.tag { padding:4px 10px; border-radius:999px; font-size:12px; color:#fff; display:inline-block;}
.credit{ background:#2e7d32;}
.debit { background:#c62828;}
.small a { color:#00eaff; text-decoration:none;}
.small a:hover{ text-decoration:underline;}
</style>
</head>
<body>
<h2>🧾 Your Transaction History</h2>

<div class="small"><a href="transfer.php">⬅ Back to Transfer</a></div>

<?php if (!empty($err)): ?>
    <p style="color:#ff6b6b;">Error: <?= htmlspecialchars($err) ?></p>
<?php endif; ?>

<table class="table">
    <thead>
        <tr>
            <th>#ID</th>
            <th>Type</th>
            <th>Amount (₹)</th>
            <th>Description</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$rows): ?>
        <tr><td colspan="5">No transactions yet.</td></tr>
    <?php else: ?>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= (int)$r['id']; ?></td>
            <td>
                <span class="tag <?= $r['type']==='credit'?'credit':'debit' ?>">
                    <?= htmlspecialchars(strtoupper($r['type'])) ?>
                </span>
            </td>
            <td><?= number_format((float)$r['amount'], 2) ?></td>
            <td><?= htmlspecialchars($r['description'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>
