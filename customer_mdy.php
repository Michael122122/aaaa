<?php
require_once 'db.php';

$id = (int)($_GET['CustomerID'] ?? 0);
if ($id <= 0) { header("Location: customer_edit.php"); exit; }

$msg = "";
$stmt = $pdo->prepare("SELECT CustomerID, Name, Phone, Email FROM customer WHERE CustomerID=?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { header("Location: customer_edit.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $Name  = trim($_POST['Name'] ?? "");
  $Phone = trim($_POST['Phone'] ?? "");
  $Email = trim($_POST['Email'] ?? "");

  if ($Name === "" || $Phone === "" || $Email === "") {
    $msg = "欄位不可空白。";
  } else {
    try {
      $upd = $pdo->prepare("UPDATE customer SET Name=?, Phone=?, Email=? WHERE CustomerID=?");
      $upd->execute([$Name, $Phone, $Email, $id]);
      header("Location: customer_edit.php");
      exit;
    } catch (PDOException $e) {
      $msg = "更新失敗（可能 Email 重複）：" . $e->getMessage();
    }
  }
}
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Edit Customer</title></head><body>
<h2>修改顧客</h2><a href="customer_edit.php">回顧客管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>
<form method="post">
CustomerID: <input value="<?= (int)$row['CustomerID'] ?>" disabled><br><br>
Name: <input name="Name" value="<?= htmlspecialchars($row['Name']) ?>" required><br><br>
Phone: <input name="Phone" value="<?= htmlspecialchars($row['Phone']) ?>" required><br><br>
Email: <input name="Email" value="<?= htmlspecialchars($row['Email']) ?>" required><br><br>
<button type="submit">更新</button>
</form>
</body></html>
