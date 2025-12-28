<?php
require_once 'db.php';

$PurchaseID = (int)($_GET['PurchaseID'] ?? 0);
if ($PurchaseID <= 0) { header("Location: purchase_edit.php"); exit; }

$msg = "";
$products = $pdo->query("SELECT ProductID, Name, Price FROM product ORDER BY ProductID")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ProductID = trim($_POST['ProductID'] ?? "");
  $Quantity = (int)($_POST['Quantity'] ?? 0);

  if ($ProductID === "" || $Quantity <= 0) {
    $msg = "請選擇產品並輸入數量（>0）。";
  } else {
    $p = $pdo->prepare("SELECT Price FROM product WHERE ProductID=?");
    $p->execute([$ProductID]);
    $price = $p->fetchColumn();

    if ($price === false) {
      $msg = "產品不存在。";
    } else {
      $SubtotalPrice = (float)$price * $Quantity;

      // 同一訂單同一產品重複新增：採覆蓋（先刪再插）
      $pdo->prepare("DELETE FROM purchase_item WHERE PurchaseID=? AND ProductID=?")->execute([$PurchaseID, $ProductID]);

      $ins = $pdo->prepare("INSERT INTO purchase_item(PurchaseID, ProductID, Quantity, SubtotalPrice) VALUES(?,?,?,?)");
      $ins->execute([$PurchaseID, $ProductID, $Quantity, $SubtotalPrice]);

      // 回寫訂單總額
      $sum = $pdo->prepare("SELECT COALESCE(SUM(SubtotalPrice),0) FROM purchase_item WHERE PurchaseID=?");
      $sum->execute([$PurchaseID]);
      $TotalAmount = (float)$sum->fetchColumn();
      $upd = $pdo->prepare("UPDATE purchase SET TotalAmount=? WHERE PurchaseID=?");
      $upd->execute([$TotalAmount, $PurchaseID]);

      $msg = "新增/更新明細成功，已更新總額。";
    }
  }
}

// 顯示目前明細
$items = $pdo->prepare("SELECT pi.ProductID, pr.Name, pi.Quantity, pi.SubtotalPrice
                        FROM purchase_item pi JOIN product pr ON pr.ProductID=pi.ProductID
                        WHERE pi.PurchaseID=? ORDER BY pi.ProductID");
$items->execute([$PurchaseID]);
$rows = $items->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Add Purchase Item</title></head><body>
<h2>訂單明細新增/更新（PurchaseID=<?= $PurchaseID ?>）</h2>
<a href="purchase_edit.php">回訂單管理</a> | <a href="purchase_items_view.php?PurchaseID=<?= $PurchaseID ?>">查看明細</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<form method="post">
Product:
<select name="ProductID" required>
  <option value="">--請選擇--</option>
  <?php foreach ($products as $p): ?>
    <option value="<?= htmlspecialchars($p['ProductID']) ?>">
      <?= htmlspecialchars($p['ProductID']) ?> - <?= htmlspecialchars($p['Name']) ?> ($<?= (int)$p['Price'] ?>)
    </option>
  <?php endforeach; ?>
</select>
Quantity: <input type="number" name="Quantity" min="1" required>
<button type="submit">新增/更新</button>
</form>

<h3>目前明細</h3>
<table border="1" cellpadding="6">
<tr><th>ProductID</th><th>Name</th><th>Quantity</th><th>SubtotalPrice</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['ProductID']) ?></td>
<td><?= htmlspecialchars($r['Name']) ?></td>
<td><?= (int)$r['Quantity'] ?></td>
<td><?= htmlspecialchars($r['SubtotalPrice']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
