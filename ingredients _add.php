<?php
require_once 'db.php';
$msg = "";

if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];

  // 被 product_ingredient 參照就不允許刪
  $chk = $pdo->prepare("SELECT COUNT(*) FROM product_ingredient WHERE IngredientID=?");
  $chk->execute([$id]);
  $cnt = (int)$chk->fetchColumn();

  if ($cnt > 0) $msg = "刪除失敗：此成分已被 product_ingredient 使用（{$cnt}筆）。";
  else {
    $del = $pdo->prepare("DELETE FROM ingredient WHERE IngredientID=?");
    $del->execute([$id]);
    $msg = "刪除成功。";
  }
}

$rows = $pdo->query("SELECT IngredientID, Name, Function, Note FROM ingredient ORDER BY IngredientID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Ingredient Manage</title></head><body>
<h2>成分管理</h2>
<a href="index.php">回首頁</a> | <a href="ingredients.php">成分清單</a> | <a href="ingredient_add.php">新增成分</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Name</th><th>Function</th><th>Note</th><th>操作</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['IngredientID'] ?></td>
<td><?= htmlspecialchars($r['Name'] ?? '') ?></td>
<td><?= htmlspecialchars($r['Function'] ?? '') ?></td>
<td><?= htmlspecialchars($r['Note']) ?></td>
<td>
<a href="ingredient_mdy.php?IngredientID=<?= (int)$r['IngredientID'] ?>">修改</a> |
<a href="ingredient_edit.php?delete=<?= (int)$r['IngredientID'] ?>" onclick="return confirm('確定刪除?')">刪除</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
