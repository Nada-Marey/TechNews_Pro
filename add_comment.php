<?php
require_once "config/database.php";
require_once "includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$postId = filter_input(INPUT_POST, "post_id", FILTER_VALIDATE_INT);
$name = trim($_POST["name"] ?? "");
$comment = trim($_POST["comment"] ?? "");

if (!$postId || $name === "" || $comment === "" || mb_strlen($name) > 100 || mb_strlen($comment) > 1000) {
    exit("Please enter valid comment information.");
}

$check = $pdo->prepare("SELECT id FROM posts WHERE id = :id AND status = 'published'");
$check->execute([":id" => $postId]);
if (!$check->fetch()) {
    exit("Post not found.");
}

$stmt = $pdo->prepare("INSERT INTO comments (post_id, name, comment) VALUES (:post_id, :name, :comment)");
$stmt->execute([":post_id" => $postId, ":name" => $name, ":comment" => $comment]);

header("Location: post.php?id=" . $postId . "&comment=added#comments");
exit;
