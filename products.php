<?php require_once __DIR__ . "/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Products</title>
</head>
<body>
  <h2>產品清單（product）</h2>
  <p>
    <a href="index.php">回首頁</a> |
    <a href="product_edit.php">進入產品管理</a>
  </p>

<?php
$stmt = $db->prepare("SELECT ProductID, CounterID, BrandName, Name, Category, Price, Volume FROM product ORDER BY ProductID");
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>ProductID</th>
      <th>CounterID</th>
      <th>BrandName</th>
      <th>Name</th>
      <th>Category</th>
      <th>Price</th>
      <th>Volume</th>
    </tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r["ProductID"]) ?></td>
        <td><?= htmlspecialchars($r["CounterID"]) ?></td>
        <td><?= htmlspecialchars($r["BrandName"]) ?></td>
        <td><?= htmlspecialchars($r["Name"]) ?></td>
        <td><?= htmlspecialchars($r["Category"]) ?></td>
        <td><?= htmlspecialchars((string)$r["Price"]) ?></td>
        <td><?= htmlspecialchars((string)$r["Volume"]) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
