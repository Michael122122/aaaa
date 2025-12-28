<?php
require_once 'db.php';
$rows = $pdo->query("SELECT CustomerID, Name, Phone, Email FROM customer ORDER BY CustomerID DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Customers</title></head><body>
<h2>顧客清單</h2>
<a href="index.php">回首頁</a> | <a href="customer_edit.php">管理顧客</a>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['CustomerID'] ?></td>
<td><?= htmlspecialchars($r['Name']) ?></td>
<td><?= htmlspecialchars($r['Phone']) ?></td>
<td><?= htmlspecialchars($r['Email']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
