<?php
require_once "db.php";

// お問い合わせ内容を取得
$sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせ一覧</title>
</head>
<body>

    <h1>お問い合わせ一覧</h1>

    <?php foreach ($contacts as $contact): ?>

        <p>ID：<?= (int)$contact["id"] ?></p>

        <section>
            <p>お名前：
                <?= htmlspecialchars($contact["name"], ENT_QUOTES, "UTF-8") ?>
            </p>

            <p>メールアドレス：
                <?= htmlspecialchars($contact["email"], ENT_QUOTES, "UTF-8") ?>
            </p>

            <p>お問い合わせ内容：
                <?= nl2br(htmlspecialchars($contact["message"], ENT_QUOTES, "UTF-8")) ?>
            </p>

            <hr>
        </section>

       <form action="delete.php" method="POST"
      onsubmit="return confirm('本当に削除しますか？');">

      <a href="edit.php?id=<?= (int)$contact["id"] ?>">
    編集
</a>

    <input type="hidden" name="id" value="<?= (int)$contact["id"] ?>">

    <button type="submit">削除</button>
</form>

    <?php endforeach; ?>

</body>
</html>