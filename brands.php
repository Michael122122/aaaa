<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT BrandName, Country, Hotline FROM brand ORDER BY BrandName");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="zh-Hant">
<head><meta charset="utf-8"><title>Brands</title></head>
<body>
<h2>品牌清單</h2>
<a href="index.php">回首頁</a> | <a href="brand_edit.php">管理品牌</a>
<table border="1" cellpadding="6">
  <tr><th>BrandName</th><th>Country</th><th>Hotline</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['BrandName']) ?></td>
      <td><?= htmlspecialchars($r['Country']) ?></td>
      <td><?= htmlspecialchars($r['Hotline']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</body></html>
