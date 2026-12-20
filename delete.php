<?php
require_once "db.php";

// POSTで送信されたIDを受け取る
$id = $_POST["id"] ?? null;

// IDがなければ処理を終了
if (!$id) {
    exit("削除するデータが指定されていません");
}

// SQLで削除する
$sql = "DELETE FROM contacts WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

// 一覧ページに戻る
header("Location: contacts.php");
exit;