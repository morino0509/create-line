<?php
require_once "db.php";

// POSTで送信されたデータを受け取る
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$name = $_POST["name"] ?? "";
$company = $_POST["company"] ?? "";
$email = $_POST["email"] ?? "";
$message = $_POST["message"] ?? "";
// 入力チェック
if (
    trim($name) === "" ||
    trim($email) === "" ||
    trim($message) === ""
) {
    header("Location: edit.php?id=" . $id . "&error=required");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: edit.php?id=" . $id . "&error=email");
    exit;
}


// IDのチェック
if (!$id || $id <= 0) {
    exit("正しいIDが指定されていません");
}

// データを更新するSQL
$sql = "UPDATE contacts
        SET name = :name,
            company = :company,
            email = :email,
            message = :message
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

// SQLを実行
$stmt->execute([
    ":name" => $name,
    ":company" => $company,
    ":email" => $email,
    ":message" => $message,
    ":id" => $id
]);

// 更新後は一覧画面へ戻る
header("Location: contacts.php");
exit;