<?php
require_once 'db.php';
$PurchaseID = (int)($_GET['PurchaseID'] ?? 0);
if ($PurchaseID <= 0) { header("Location: purchase_edit.php"); exit; }

$msg = "";
if (isset($_GET['delpid'])) {
  $ProductID = $_GET['delpid'];

  $pdo->prepare("DELETE FROM purchase_item WHERE PurchaseID=? AND ProductID=?")->execute([$PurchaseID, $ProductID]);

  // 回寫總額
  $sum = $pdo->prepare("SELECT COALESCE(SUM(SubtotalPrice),0) FROM purchase_item WHERE PurchaseID=?");
  $sum->execute([$PurchaseID]);
  $TotalAmount = (float)$sum->fetchColumn();
  $pdo->prepare("UPDATE purchase SET TotalAmount=? WHERE PurchaseID=?")->execute([$TotalAmount, $PurchaseID]);

  $msg = "刪除明細成功，已更新總額。";
}

$items = $pdo->prepare("SELECT pi.ProductID, pr.Name, pi.Quantity, pi.SubtotalPrice
                        FROM purchase_item pi JOIN product pr ON pr.ProductID=pi.ProductID
                        WHERE pi.PurchaseID=? ORDER BY pi.ProductID");
$items->execute([$PurchaseID]);
$rows = $items->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Purchase Items</title></head><body>
<h2>訂單明細（PurchaseID=<?= $PurchaseID ?>）</h2>
<a href="purchase_edit.php">回訂單管理</a> | <a href="purchase_item_add.php?PurchaseID=<?= $PurchaseID ?>">新增/更新明細</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<table border="1" cellpadding="6">
<tr><th>ProductID</th><th>Name</th><th>Quantity</th><th>SubtotalPrice</th><th>操作</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['ProductID']) ?></td>
<td><?= htmlspecialchars($r['Name']) ?></td>
<td><?= (int)$r['Quantity'] ?></td>
<td><?= htmlspecialchars($r['SubtotalPrice']) ?></td>
<td>
<a href="purchase_items_view.php?PurchaseID=<?= $PurchaseID ?>&delpid=<?= urlencode($r['ProductID']) ?>"
   onclick="return confirm('確定刪除?')">刪除</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
