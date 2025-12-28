<?php
require_once 'db.php';

$BrandName = $_GET['BrandName'] ?? "";
if ($BrandName === "") { header("Location: brand_edit.php"); exit; }

$msg = "";
$stmt = $pdo->prepare("SELECT BrandName, Country, Hotline FROM brand WHERE BrandName=?");
$stmt->execute([$BrandName]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { header("Location: brand_edit.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $Country = trim($_POST['Country'] ?? "");
  $Hotline = trim($_POST['Hotline'] ?? "");
  if ($Country === "" || $Hotline === "") {
    $msg = "Country/Hotline 不可空白。";
  } else {
    $upd = $pdo->prepare("UPDATE brand SET Country=?, Hotline=? WHERE BrandName=?");
    $upd->execute([$Country, $Hotline, $BrandName]);
    header("Location: brand_edit.php");
    exit;
  }
}
?>
<!doctype html>
<html lang="zh-Hant">
<head><meta charset="utf-8"><title>Edit Brand</title></head>
<body>
<h2>修改品牌</h2>
<a href="brand_edit.php">回品牌管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>

<form method="post">
  BrandName: <input value="<?= htmlspecialchars($row['BrandName']) ?>" disabled><br><br>
  Country: <input name="Country" value="<?= htmlspecialchars($row['Country']) ?>" required><br><br>
  Hotline: <input name="Hotline" value="<?= htmlspecialchars($row['Hotline']) ?>" required><br><br>
  <button type="submit">更新</button>
</form>
</body></html>
