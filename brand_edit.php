<?php
require_once 'db.php';

$msg = "";
if (isset($_GET['delete'])) {
  $brand = $_GET['delete'];

  // 被 product 參照就不允許刪
  $chk = $pdo->prepare("SELECT COUNT(*) FROM product WHERE BrandName = ?");
  $chk->execute([$brand]);
  $cnt = (int)$chk->fetchColumn();

  if ($cnt > 0) {
    $msg = "刪除失敗：此品牌已被 product 使用（{$cnt}筆）。";
  } else {
    $del = $pdo->prepare("DELETE FROM brand WHERE BrandName = ?");
    $del->execute([$brand]);
    $msg = "刪除成功。";
  }
}

$stmt = $pdo->query("SELECT BrandName, Country, Hotline FROM brand ORDER BY BrandName");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="zh-Hant">
<head><meta charset="utf-8"><title>Brand Manage</title></head>
<body>
<h2>品牌管理</h2>
<a href="index.php">回首頁</a> | <a href="brands.php">品牌清單</a> | <a href="brand_add.php">新增品牌</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<table border="1" cellpadding="6">
  <tr><th>BrandName</th><th>Country</th><th>Hotline</th><th>操作</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['BrandName']) ?></td>
      <td><?= htmlspecialchars($r['Country']) ?></td>
      <td><?= htmlspecialchars($r['Hotline']) ?></td>
      <td>
        <a href="brand_mdy.php?BrandName=<?= urlencode($r['BrandName']) ?>">修改</a> |
        <a href="brand_edit.php?delete=<?= urlencode($r['BrandName']) ?>" onclick="return confirm('確定刪除?')">刪除</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</body></html>
