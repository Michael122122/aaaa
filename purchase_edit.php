<?php
require_once 'db.php';
$msg = "";

if (isset($_GET['delete'])) {
  $pid = (int)$_GET['delete'];

  // 先刪明細，再刪訂單（避免 FK 擋）
  $pdo->prepare("DELETE FROM purchase_item WHERE PurchaseID=?")->execute([$pid]);
  $pdo->prepare("DELETE FROM purchase WHERE PurchaseID=?")->execute([$pid]);
  $msg = "刪除訂單成功（含明細）。";
}

$sql = "SELECT p.PurchaseID, p.CustomerID, c.Name AS CustomerName, p.PurchaseDate, p.TotalAmount
        FROM purchase p
        JOIN customer c ON c.CustomerID = p.CustomerID
        ORDER BY p.PurchaseID DESC";
$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Purchase Manage</title></head><body>
<h2>訂單管理</h2>
<a href="index.php">回首頁</a> | <a href="purchases.php">訂單清單</a> | <a href="purchase_add.php">新增訂單</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<table border="1" cellpadding="6">
<tr><th>PurchaseID</th><th>Customer</th><th>Date</th><th>Total</th><th>操作</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['PurchaseID'] ?></td>
<td><?= (int)$r['CustomerID'] ?> - <?= htmlspecialchars($r['CustomerName']) ?></td>
<td><?= htmlspecialchars($r['PurchaseDate']) ?></td>
<td><?= htmlspecialchars($r['TotalAmount']) ?></td>
<td>
<a href="purchase_item_add.php?PurchaseID=<?= (int)$r['PurchaseID'] ?>">新增/更新明細</a> |
<a href="purchase_items_view.php?PurchaseID=<?= (int)$r['PurchaseID'] ?>">查看明細</a> |
<a href="purchase_edit.php?delete=<?= (int)$r['PurchaseID'] ?>" onclick="return confirm('確定刪除訂單（含明細）?')">刪除</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
