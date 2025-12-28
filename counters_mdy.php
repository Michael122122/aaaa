<?php require_once __DIR__ . "/db.php"; ?>

<?php
$id = $_GET["id"] ?? "";
if ($id === "") {
    die("Missing id");
}

$msg = "";

// 讀取原資料
$sel = $db->prepare("SELECT CounterID, Location, BusinessHour FROM counter WHERE CounterID = ?");
$sel->execute([$id]);
$row = $sel->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    die("Counter not found");
}

// 送出修改
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $Location = trim($_POST["Location"] ?? "");
    $BusinessHour = trim($_POST["BusinessHour"] ?? "");

    if ($Location === "" || $BusinessHour === "") {
        $msg = "Location / BusinessHour 必填。";
    } else {
        $upd = $db->prepare("UPDATE counter SET Location = ?, BusinessHour = ? WHERE CounterID = ?");
        $upd->execute([$Location, $BusinessHour, $id]);
        header("Location: counters_edit.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Counters Modify</title>
</head>
<body>
  <h2>修改專櫃（counter_mdy）</h2>
  <p><a href="counters_edit.php">回專櫃管理</a></p>

  <?php if ($msg !== ""): ?>
    <p style="color:#b00;"><?= $msg ?></p>
  <?php endif; ?>

  <form method="post">
    <p>CounterID（不可改）：<b><?= htmlspecialchars($row["CounterID"]) ?></b></p>
    <p>Location：<input type="text" name="Location" value="<?= htmlspecialchars($row["Location"]) ?>" maxlength="255" required></p>
    <p>BusinessHour：<input type="text" name="BusinessHour" value="<?= htmlspecialchars($row["BusinessHour"]) ?>" maxlength="50" required></p>
    <button type="submit">儲存修改</button>
  </form>
</body>
</html>
