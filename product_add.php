<?php require_once __DIR__ . "/db.php"; ?>

<?php
// 讀取下拉選單資料
$counters = $db->query("SELECT CounterID FROM counter ORDER BY CounterID")->fetchAll(PDO::FETCH_COLUMN);
$brands   = $db->query("SELECT BrandName FROM brand ORDER BY BrandName")->fetchAll(PDO::FETCH_COLUMN);

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ProductID = trim($_POST["ProductID"] ?? "");
    $CounterID = trim($_POST["CounterID"] ?? "");
    $BrandName = trim($_POST["BrandName"] ?? "");
    $Name = trim($_POST["Name"] ?? "");
    $Category = trim($_POST["Category"] ?? "");
    $Price = trim($_POST["Price"] ?? "");
    $Volume = trim($_POST["Volume"] ?? "");

    if ($ProductID==="" || $CounterID==="" || $BrandName==="" || $Name==="" || $Category==="" || $Price==="" || $Volume==="") {
        $msg = "所有欄位都必填。";
    } elseif (!ctype_digit($Price) || !ctype_digit($Volume)) {
        $msg = "Price / Volume 必須是整數。";
    } else {
        try {
            $ins = $db->prepare("INSERT INTO product (ProductID, CounterID, BrandName, Name, Category, Price, Volume)
                                 VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->execute([$ProductID, $CounterID, $BrandName, $Name, $Category, (int)$Price, (int)$Volume]);
            header("Location: product_edit.php");
            exit;
        } catch (PDOException $e) {
            $msg = "新增失敗：" . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Product Add</title>
</head>
<body>
  <h2>新增產品（product_add）</h2>
  <p><a href="product_edit.php">回產品管理</a></p>

  <?php if ($msg !== ""): ?>
    <p style="color:#b00;"><?= $msg ?></p>
  <?php endif; ?>

  <form method="post">
    <p>ProductID：<input type="text" name="ProductID" maxlength="20" required></p>

    <p>CounterID：
      <select name="CounterID" required>
        <option value="">--請選擇--</option>
        <?php foreach ($counters as $c): ?>
          <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
      </select>
    </p>

    <p>BrandName：
      <select name="BrandName" required>
        <option value="">--請選擇--</option>
        <?php foreach ($brands as $b): ?>
          <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
        <?php endforeach; ?>
      </select>
    </p>

    <p>Name：<input type="text" name="Name" maxlength="255" required></p>
    <p>Category：<input type="text" name="Category" maxlength="100" required></p>
    <p>Price：<input type="number" name="Price" min="0" required></p>
    <p>Volume：<input type="number" name="Volume" min="0" required></p>

    <button type="submit">新增</button>
  </form>
</body>
</html>
