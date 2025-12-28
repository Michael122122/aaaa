<?php
require_once 'db.php';
$msg = "";

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];

  // 若顧客已有訂單，避免刪除造成關聯資料不一致
  $chk = $pdo->prepare("SELECT COUNT(*) FROM purchase WHERE CustomerID=?");
  $chk->execute([$id]);
  $cnt = (int)$chk->fetchColumn();

  if ($cnt > 0) {
    $msg = "刪除失敗：此顧客已有訂單（{$cnt}筆）。";
  } else {
    $del = $pdo->prepare("DELETE FROM customer WHERE CustomerID=?");
    $del->execute([$id]);
    $msg = "刪除成功。";
  }
}

$rows = $pdo->query("SELECT CustomerID, Name, Phone, Email FROM customer ORDER BY CustomerID DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Customer Manage</title></head><body>
<h2>顧客管理</h2>
<a href="index.php">回首頁</a> | <a href="customers.php">顧客清單</a> | <a href="customer_add.php">新增顧客</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>操作</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['CustomerID'] ?></td>
<td><?= htmlspecialchars($r['Name']) ?></td>
<td><?= htmlspecialchars($r['Phone']) ?></td>
<td><?= htmlspecialchars($r['Email']) ?></td>
<td>
<a href="customer_mdy.php?CustomerID=<?= (int)$r['CustomerID'] ?>">修改</a> |
<a href="customer_edit.php?delete=<?= (int)$r['CustomerID'] ?>" onclick="return confirm('確定刪除?')">刪除</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
