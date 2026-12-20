<?php
require_once "db.php";

// URLからIDを取得
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    exit("正しいIDが指定されていません");
}

// IDに一致するお問い合わせを取得
$sql = "SELECT * FROM contacts WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":id" => $id
]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    exit("お問い合わせが見つかりません");
}
?>

<h1>お問い合わせ編集</h1>
<?php if (isset($_GET["error"])): ?>

    <?php if ($_GET["error"] === "required"): ?>
        <p>必須項目を入力してください。</p>

    <?php elseif ($_GET["error"] === "email"): ?>
        <p>メールアドレスの形式が正しくありません。</p>

    <?php endif; ?>

<?php endif; ?>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= (int)$contact["id"] ?>">

    <p>
        お名前：
        <input type="text" name="name"
            value="<?= htmlspecialchars($contact["name"], ENT_QUOTES, "UTF-8") ?>">
    </p>

    <p>
        会社名：
        <input type="text" name="company"
            value="<?= htmlspecialchars($contact["company"], ENT_QUOTES, "UTF-8") ?>">
    </p>

    <p>
        メールアドレス：
        <input type="email" name="email"
            value="<?= htmlspecialchars($contact["email"], ENT_QUOTES, "UTF-8") ?>">
    </p>

    <p>
        お問い合わせ内容：
        <textarea name="message"><?= htmlspecialchars($contact["message"], ENT_QUOTES, "UTF-8") ?></textarea>
    </p>

    <button type="submit">更新する</button>

</form>