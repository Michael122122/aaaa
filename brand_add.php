<?php
require_once 'db.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $BrandName = trim($_POST['BrandName'] ?? "");
  $Country   = trim($_POST['Country'] ?? "");
  $Hotline   = trim($_POST['Hotline'] ?? "");

  if ($BrandName === "" || $Country === "" || $Hotline === "") {
    $msg = "請填寫所有欄位。";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO brand(BrandName, Country, Hotline) VALUES(?,?,?)");
      $stmt->execute([$BrandName, $Country, $Hotline]);
      header("Location: brand_edit.php");
      exit;
    } catch (PDOException $e) {
      $msg = "新增失敗：" . $e->getMessage();
    }
  }
}
?>
<!doctype html>
<html lang="zh-Hant">
<head><meta charset="utf-8"><title>Add Brand</title></head>
<body>
<h2>新增品牌</h2>
<a href="brand_edit.php">回品牌管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>
<form method="post">
  BrandName: <input name="BrandName" required><br><br>
  Country: <input name="Country" required><br><br>
  Hotline: <input name="Hotline" required><br><br>
  <button type="submit">新增</button>
</form>
</body></html>
