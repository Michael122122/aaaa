<?php
require_once 'db.php';
$sql = "SELECT p.PurchaseID, p.CustomerID, c.Name AS CustomerName, p.PurchaseDate, p.TotalAmount
        FROM purchase p
        JOIN customer c ON c.CustomerID = p.CustomerID
        ORDER BY p.PurchaseID DESC";
$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Purchases</title></head><body>
<h2>訂單清單</h2>
<a href="index.php">回首頁</a> | <a href="purchase_edit.php">管理訂單</a>
<table border="1" cellpadding="6">
<tr><th>PurchaseID</th><th>Customer</th><th>PurchaseDate</th><th>TotalAmount</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['PurchaseID'] ?></td>
<td><?= (int)$r['CustomerID'] ?> - <?= htmlspecialchars($r['CustomerName']) ?></td>
<td><?= htmlspecialchars($r['PurchaseDate']) ?></td>
<td><?= htmlspecialchars($r['TotalAmount']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
