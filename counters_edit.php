<?php require_once __DIR__ . "/db.php"; ?>

<?php
// 刪除動作：?action=delete&id=xxx
if (isset($_GET["action"], $_GET["id"]) && $_GET["action"] === "delete") {
    $id = $_GET["id"];

    // 若有其他表參照 counter（你目前 SQL 沒設 FK，但資料邏輯上 product 會用 CounterID）
    // 這裡先做「保守」：若該 CounterID 已被 product 使用，提示不能刪
    $chk = $db->prepare("SELECT COUNT(*) AS c FROM product WHERE CounterID = ?");
    $chk->execute([$id]);
    $cnt = (int)($chk->fetch(PDO::FETCH_ASSOC)["c"] ?? 0);

    if ($cnt > 0) {
        $msg = "刪除失敗：此 CounterID 已被 product 使用（有 $cnt 筆）。";
    } else {
        $del = $db->prepare("DELETE FROM counter WHERE CounterID = ?");
        $del->execute([$id]);
        $msg = "已刪除 CounterID = " . htmlspecialchars($id);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Counters Edit</title>
</head>
<body>
  <h2>專櫃管理（counter_edit）</h2>
  <p>
    <a href="counters.php">回專櫃清單</a> |
    <a href="counters_add.php">新增專櫃</a> |
    <a href="index.php">回首頁</a>
  </p>

  <?php if (!empty($msg)): ?>
    <p style="color: #b00;"><?= $msg ?></p>
  <?php endif; ?>

<?php
$stmt = $db->prepare("SELECT CounterID, Location, BusinessHour FROM counter ORDER BY CounterID");
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>CounterID</th>
      <th>Location</th>
      <th>BusinessHour</th>
      <th>操作</th>
    </tr>

    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r["CounterID"]) ?></td>
        <td><?= htmlspecialchars($r["Location"]) ?></td>
        <td><?= htmlspecialchars($r["BusinessHour"]) ?></td>
        <td>
          <a href="counters_mdy.php?id=<?= urlencode($r["CounterID"]) ?>">修改</a>
          |
          <a href="counters_edit.php?action=delete&id=<?= urlencode($r["CounterID"]) ?>"
             onclick="return confirm('確定要刪除 CounterID=<?= htmlspecialchars($r['CounterID']) ?> 嗎？');">
             刪除
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
