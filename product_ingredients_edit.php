<?php
require_once 'db.php';

$ProductID = $_GET['ProductID'] ?? "";

// 若未指定 ProductID，先讓使用者選擇商品
if ($ProductID === "") {
  $products = $pdo->query("SELECT ProductID, Name FROM product ORDER BY ProductID")->fetchAll(PDO::FETCH_ASSOC);
  ?>
  <!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Select Product</title></head><body>
  <h2>選擇要編輯成分的產品</h2>
  <a href="index.php">回首頁</a>
  <form method="get">
    <select name="ProductID" required>
      <option value="">--請選擇--</option>
      <?php foreach ($products as $p): ?>
        <option value="<?= htmlspecialchars($p['ProductID']) ?>"><?= htmlspecialchars($p['ProductID']) ?> - <?= htmlspecialchars($p['Name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">進入</button>
  </form>
  </body></html>
  <?php
  exit;
}

$msg = "";

// 新增/更新成分比例
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $IngredientID = (int)($_POST['IngredientID'] ?? 0);
  $Percentage   = (float)($_POST['Percentage'] ?? 0);

  if ($IngredientID <= 0 || $Percentage <= 0) {
    $msg = "請選成分且 Percentage > 0。";
  } else {
    // 覆蓋寫入（同一組 PK）
    $pdo->prepare("DELETE FROM product_ingredient WHERE ProductID=? AND IngredientID=?")->execute([$ProductID, $IngredientID]);
    $ins = $pdo->prepare("INSERT INTO product_ingredient(ProductID, IngredientID, Percentage) VALUES(?,?,?)");
    $ins->execute([$ProductID, $IngredientID, $Percentage]);
    $msg = "更新成功。";
  }
}

// 刪除某個成分關聯
if (isset($_GET['delIng'])) {
  $IngredientID = (int)$_GET['delIng'];
  $pdo->prepare("DELETE FROM product_ingredient WHERE ProductID=? AND IngredientID=?")->execute([$ProductID, $IngredientID]);
  $msg = "刪除成功。";
}

$ingredients = $pdo->query("SELECT IngredientID, Name FROM ingredient ORDER BY IngredientID")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT pi.IngredientID, i.Name, pi.Percentage
                       FROM product_ingredient pi JOIN ingredient i ON i.IngredientID=pi.IngredientID
                       WHERE pi.ProductID=? ORDER BY pi.IngredientID");
$stmt->execute([$ProductID]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Product Ingredient</title></head><body>
<h2>產品成分管理（ProductID=<?= htmlspecialchars($ProductID) ?>）</h2>
<a href="product_edit.php">回產品管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<form method="post">
Ingredient:
<select name="IngredientID" required>
  <option value="">--請選擇--</option>
  <?php foreach ($ingredients as $i): ?>
    <option value="<?= (int)$i['IngredientID'] ?>"><?= (int)$i['IngredientID'] ?> - <?= htmlspecialchars($i['Name'] ?? '') ?></option>
  <?php endforeach; ?>
</select>
Percentage: <input type="number" step="0.01" name="Percentage" min="0.01" required>
<button type="submit">新增/更新</button>
</form>

<h3>目前成分</h3>
<table border="1" cellpadding="6">
<tr><th>IngredientID</th><th>Name</th><th>Percentage</th><th>操作</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= (int)$r['IngredientID'] ?></td>
<td><?= htmlspecialchars($r['Name'] ?? '') ?></td>
<td><?= htmlspecialchars($r['Percentage']) ?></td>
<td>
<a href="product_ingredients_edit.php?ProductID=<?= urlencode($ProductID) ?>&delIng=<?= (int)$r['IngredientID'] ?>"
   onclick="return confirm('確定刪除?')">刪除</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
