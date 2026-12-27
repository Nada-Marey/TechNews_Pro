<?php
require_once "config/database.php";
require_once "includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit("Comment not found.");
}

$stmt = $pdo->prepare("SELECT post_id FROM comments WHERE id = :id");
$stmt->execute([":id" => $id]);
$comment = $stmt->fetch();

if (!$comment) {
    http_response_code(404);
    exit("Comment not found.");
}

$delete = $pdo->prepare("DELETE FROM comments WHERE id = :id");
$delete->execute([":id" => $id]);

header("Location: post.php?id=" . (int)$comment["post_id"] . "&comment=deleted#comments");
exit;
