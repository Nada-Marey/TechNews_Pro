<?php
require_once "../config/database.php";
require_once "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = :id");
    $stmt->execute([":id" => $id]);
    $post = $stmt->fetch();

    $delete = $pdo->prepare("DELETE FROM posts WHERE id = :id");
    $delete->execute([":id" => $id]);

    if ($post) delete_image($post["image"]);
}
header("Location: index.php?message=" . urlencode("Post deleted if it existed."));
exit;
