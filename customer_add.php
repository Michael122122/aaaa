<?php
require_once 'db.php';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $Name  = trim($_POST['Name'] ?? "");
  $Phone = trim($_POST['Phone'] ?? "");
  $Email = trim($_POST['Email'] ?? "");

  if ($Name === "" || $Phone === "" || $Email === "") {
    $msg = "請填寫所有欄位。";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO customer(Name, Phone, Email) VALUES(?,?,?)");
      $stmt->execute([$Name, $Phone, $Email]);
      header("Location: customer_edit.php");
      exit;
    } catch (PDOException $e) {
      $msg = "新增失敗（可能 Email 重複）：" . $e->getMessage();
    }
  }
}
?>
<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8"><title>Add Customer</title></head><body>
<h2>新增顧客</h2><a href="customer_edit.php">回顧客管理</a>
<p style="color:crimson;"><?= htmlspecialchars($msg) ?></p>
<form method="post">
Name: <input name="Name" required><br><br>
Phone: <input name="Phone" required><br><br>
Email: <input name="Email" required><br><br>
<button type="submit">新增</button>
</form>
</body></html>
