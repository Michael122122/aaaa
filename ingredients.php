<?php
require_once 'db.php';
$rows = $pdo->query("SELECT IngredientID, Name, Function, Note FROM ingredient ORDER BY IngredientID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Ingredients</title></head><body>
<h2>成分清單</h2>
<a href="index.php">回首頁</a> | <a href="ingredient_edit.php">管理成分</a>
<table border="1" cellpadding="6">
<tr><th>IngredientID</th><th>Name</th><th>Function</th><th>Note</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['IngredientID'] ?></td>
<td><?= htmlspecialchars($r['Name'] ?? '') ?></td>
<td><?= htmlspecialchars($r['Function'] ?? '') ?></td>
<td><?= htmlspecialchars($r['Note']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
