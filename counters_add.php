<?php require_once __DIR__ . "/db.php"; ?>

<?php
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $CounterID = trim($_POST["CounterID"] ?? "");
    $Location = trim($_POST["Location"] ?? "");
    $BusinessHour = trim($_POST["BusinessHour"] ?? "");

    if ($CounterID === "" || $Location === "" || $BusinessHour === "") {
        $msg = "所有欄位都必填。";
    } else {
        try {
            $ins = $db->prepare("INSERT INTO counter (CounterID, Location, BusinessHour) VALUES (?, ?, ?)");
            $ins->execute([$CounterID, $Location, $BusinessHour]);
            header("Location: counters_edit.php");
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
  <title>Counters Add</title>
</head>
<body>
  <h2>新增專櫃（counter_add）</h2>
  <p><a href="counters_edit.php">回專櫃管理</a></p>

  <?php if ($msg !== ""): ?>
    <p style="color:#b00;"><?= $msg ?></p>
  <?php endif; ?>

  <form method="post">
    <p>CounterID：<input type="text" name="CounterID" maxlength="50" required></p>
    <p>Location：<input type="text" name="Location" maxlength="255" required></p>
    <p>BusinessHour：<input type="text" name="BusinessHour" maxlength="50" required></p>
    <button type="submit">新增</button>
  </form>
</body>
</html>
