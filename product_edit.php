<?php require_once __DIR__ . "/db.php"; ?>

<?php
if (isset($_GET["action"], $_GET["id"]) && $_GET["action"] === "delete") {
    $id = $_GET["id"];

    // 若 purchase_item/product_ingredient 參照 product，先做保守檢查
    $chk1 = $db->prepare("SELECT COUNT(*) AS c FROM purchase_item WHERE ProductID = ?");
    $chk1->execute([$id]);
    $c1 = (int)($chk1->fetch(PDO::FETCH_ASSOC)["c"] ?? 0);

    $chk2 = $db->prepare("SELECT COUNT(*) AS c FROM product_ingredient WHERE ProductID = ?");
    $chk2->execute([$id]);
    $c2 = (int)($chk2->fetch(PDO::FETCH_ASSOC)["c"] ?? 0);

    if ($c1 > 0 || $c2 > 0) {
        $msg = "刪除失敗：此 ProductID 已被其他表使用（purchase_item=$c1, product_ingredient=$c2）。";
    } else {
        $del = $db->prepare("DELETE FROM product WHERE ProductID = ?");
        $del->execute([$id]);
        $msg = "已刪除 ProductID = " . htmlspecialchars($id);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Product Edit</title>
</head>
<body>
  <h2>產品管理（product_edit）</h2>
  <p>
    <a href="products.php">回產品清單</a> |
    <a href="product_add.php">新增產品</a> |
    <a href="index.php">回首頁</a>
  </p>

  <?php if (!empty($msg)): ?>
    <p style="color:#b00;"><?= $msg ?></p>
  <?php endif; ?>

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
      <th>操作</th>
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
        <td>
          <a href="product_mdy.php?id=<?= urlencode($r["ProductID"]) ?>">修改</a>
          |
          <a href="product_edit.php?action=delete&id=<?= urlencode($r["ProductID"]) ?>"
             onclick="return confirm('確定要刪除 ProductID=<?= htmlspecialchars($r['ProductID']) ?> 嗎？');">
             刪除
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
