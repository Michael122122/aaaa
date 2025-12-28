<?php require_once __DIR__ . "/db.php"; ?>

<?php
$id = $_GET["id"] ?? "";
if ($id === "") {
    die("Missing id");
}

// 下拉選單資料
$counters = $db->query("SELECT CounterID FROM counter ORDER BY CounterID")->fetchAll(PDO::FETCH_COLUMN);
$brands   = $db->query("SELECT BrandName FROM brand ORDER BY BrandName")->fetchAll(PDO::FETCH_COLUMN);

// 讀原資料
$sel = $db->prepare("SELECT ProductID, CounterID, BrandName, Name, Category, Price, Volume FROM product WHERE ProductID = ?");
$sel->execute([$id]);
$row = $sel->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    die("Product not found");
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $CounterID = trim($_POST["CounterID"] ?? "");
    $BrandName = trim($_POST["BrandName"] ?? "");
    $Name = trim($_POST["Name"] ?? "");
    $Category = trim($_POST["Category"] ?? "");
    $Price = trim($_POST["Price"] ?? "");
    $Volume = trim($_POST["Volume"] ?? "");

    if ($CounterID==="" || $BrandName==="" || $Name==="" || $Category==="" || $Price==="" || $Volume==="") {
        $msg = "所有欄位都必填。";
    } elseif (!ctype_digit($Price) || !ctype_digit($Volume)) {
        $msg = "Price / Volume 必須是整數。";
    } else {
        $upd = $db->prepare("UPDATE product
                             SET CounterID=?, BrandName=?, Name=?, Category=?, Price=?, Volume=?
                             WHERE ProductID=?");
        $upd->execute([$CounterID, $BrandName, $Name, $Category, (int)$Price, (int)$Volume, $id]);
        header("Location: product_edit.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Product Modify</title>
</head>
<body>
  <h2>修改產品（product_mdy）</h2>
  <p><a href="product_edit.php">回產品管理</a></p>

  <?php if ($msg !== ""): ?>
    <p style="color:#b00;"><?= $msg ?></p>
  <?php endif; ?>

  <form method="post">
    <p>ProductID（不可改）：<b><?= htmlspecialchars($row["ProductID"]) ?></b></p>

    <p>CounterID：
      <select name="CounterID" required>
        <?php foreach ($counters as $c): ?>
          <option value="<?= htmlspecialchars($c) ?>" <?= ($c === $row["CounterID"]) ? "selected" : "" ?>>
            <?= htmlspecialchars($c) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>

    <p>BrandName：
      <select name="BrandName" required>
        <?php foreach ($brands as $b): ?>
          <option value="<?= htmlspecialchars($b) ?>" <?= ($b === $row["BrandName"]) ? "selected" : "" ?>>
            <?= htmlspecialchars($b) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>

    <p>Name：<input type="text" name="Name" value="<?= htmlspecialchars($row["Name"]) ?>" maxlength="255" required></p>
    <p>Category：<input type="text" name="Category" value="<?= htmlspecialchars($row["Category"]) ?>" maxlength="100" required></p>
    <p>Price：<input type="number" name="Price" value="<?= htmlspecialchars((string)$row["Price"]) ?>" min="0" required></p>
    <p>Volume：<input type="number" name="Volume" value="<?= htmlspecialchars((string)$row["Volume"]) ?>" min="0" required></p>

    <button type="submit">儲存修改</button>
  </form>
</body>
</html>
