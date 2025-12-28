<?php
require_once 'db.php';

$id = (int)($_GET['IngredientID'] ?? 0);
if ($id <= 0) { header("Location: ingredient_edit.php"); exit; }

$msg = "";
$stmt = $pdo->prepare("SELECT IngredientID, Name, Function, Note FROM ingredient WHERE IngredientID=?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { header("Location: ingredient_edit.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $Name = $_POST['Name'] ?? null;
  $Function = $_POST['Function'] ?? null;
  $Note = trim($_POST['Note'] ?? "");
  if ($Note === "") $msg = "Note 必填。";
  else {
    $upd = $pdo->prepare("UPDATE ingredient SET Name=?, Function=?, Note=? WHERE IngredientID=?");
    $upd->execute([$Name, $Function, $Note, $id]);
    header("Location: ingredient_edit.php"); exit;
  }
}
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Edit Ingredient</title></head><body>
<h2>修改成分</h2><a href="ingredient_edit.php">回成分管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>
<form method="post">
IngredientID: <input value="<?= (int)$row['IngredientID'] ?>" disabled><br><br>
Name: <input name="Name" value="<?= htmlspecialchars($row['Name'] ?? '') ?>"><br><br>
Function: <input name="Function" value="<?= htmlspecialchars($row['Function'] ?? '') ?>"><br><br>
Note: <input name="Note" value="<?= htmlspecialchars($row['Note']) ?>" required><br><br>
<button type="submit">更新</button>
</form>
</body></html>
