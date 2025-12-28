<?php require_once __DIR__ . "/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Counters</title>
</head>
<body>
  <h2>專櫃清單（counter）</h2>
  <p>
    <a href="index.php">回首頁</a> |
    <a href="counters_edit.php">進入專櫃管理</a>
  </p>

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
    </tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r["CounterID"]) ?></td>
        <td><?= htmlspecialchars($r["Location"]) ?></td>
        <td><?= htmlspecialchars($r["BusinessHour"]) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
