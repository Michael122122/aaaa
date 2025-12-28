<?php
require_once 'db.php';
$msg = "";

$customers = $pdo->query("SELECT CustomerID, Name FROM customer ORDER BY CustomerID DESC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $CustomerID = (int)($_POST['CustomerID'] ?? 0);
  $PurchaseDate = trim($_POST['PurchaseDate'] ?? "");
  if ($CustomerID <= 0 || $PurchaseDate === "") {
    $msg = "請選擇顧客並輸入日期。";
  } else {
    // 先建訂單，TotalAmount 暫設 0，後續新增明細會回寫
    $stmt = $pdo->prepare("INSERT INTO purchase(CustomerID, PurchaseDate, TotalAmount) VALUES(?,?,0)");
    $stmt->execute([$CustomerID, $PurchaseDate]);
    $pid = (int)$pdo->lastInsertId();
    header("Location: purchase_item_add.php?PurchaseID={$pid}");
    exit;
  }
}
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Add Purchase</title></head><body>
<h2>新增訂單</h2><a href="purchase_edit.php">回訂單管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<form method="post">
Customer:
<select name="CustomerID" required>
  <option value="">--請選擇--</option>
  <?php foreach ($customers as $c): ?>
    <option value="<?= (int)$c['CustomerID'] ?>"><?= (int)$c['CustomerID'] ?> - <?= htmlspecialchars($c['Name']) ?></option>
  <?php endforeach; ?>
</select><br><br>
PurchaseDate (YYYY-MM-DD HH:MM:SS):
<input name="PurchaseDate" value="<?= htmlspecialchars(date('Y-m-d H:i:s')) ?>" required><br><br>
<button type="submit">建立訂單</button>
</form>
</body></html>
