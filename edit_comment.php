<?php
require_once "config/database.php";
require_once "includes/functions.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit("Comment not found.");
}

$stmt = $pdo->prepare(
    "SELECT comments.*, posts.title AS post_title
     FROM comments INNER JOIN posts ON comments.post_id = posts.id
     WHERE comments.id = :id AND posts.status = 'published'"
);
$stmt->execute([":id" => $id]);
$comment = $stmt->fetch();

if (!$comment) {
    http_response_code(404);
    exit("Comment not found.");
}

$error = "";
$name = $comment["name"];
$text = $comment["comment"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $text = trim($_POST["comment"] ?? "");

    if ($name === "" || $text === "" || mb_strlen($name) > 100 || mb_strlen($text) > 1000) {
        $error = "Please enter a valid name (max 100 characters) and comment (max 1000 characters).";
    } else {
        $update = $pdo->prepare("UPDATE comments SET name = :name, comment = :comment WHERE id = :id");
        $update->execute([":name" => $name, ":comment" => $text, ":id" => $id]);
        header("Location: post.php?id=" . (int)$comment["post_id"] . "&comment=updated#comments");
        exit;
    }
}

$pageTitle = "Edit Comment";
$baseUrl = "";
require "includes/header.php";
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h2 mb-1">Edit Comment</h1>
        <p class="text-secondary">On: <?= e($comment["post_title"]) ?></p>

        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

        <form action="edit_comment.php?id=<?= (int)$id ?>" method="POST" class="card card-body">
            <div class="mb-3">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" maxlength="100" required value="<?= e($name) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="comment">Comment</label>
                <textarea class="form-control" id="comment" name="comment" rows="5" maxlength="1000" required><?= e($text) ?></textarea>
            </div>
            <div>
                <button class="btn btn-primary">Update Comment</button>
                <a href="post.php?id=<?= (int)$comment["post_id"] ?>#comments" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require "includes/footer.php"; ?>
