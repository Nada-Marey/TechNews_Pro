<?php
require_once "config/database.php";
require_once "includes/functions.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit("Post not found.");
}

$stmt = $pdo->prepare(
    "SELECT posts.*, categories.name AS category_name
     FROM posts INNER JOIN categories ON posts.category_id = categories.id
     WHERE posts.id = :id AND posts.status = 'published'"
);
$stmt->execute([":id" => $id]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    exit("Post not found.");
}

$commentsStmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = :id ORDER BY created_at DESC");
$commentsStmt->execute([":id" => $id]);
$comments = $commentsStmt->fetchAll();

$commentMessages = [
    "added"   => "Your comment was added.",
    "updated" => "The comment was updated.",
    "deleted" => "The comment was deleted."
];

$commentFlash = is_string($_GET["comment"] ?? null) ? $_GET["comment"] : "";

$pageTitle = $post["title"];
$baseUrl = "";
require "includes/header.php";
?>
<div class="row justify-content-center">
    <article class="col-lg-9">
        <a href="index.php" class="text-decoration-none">&larr; Back to news</a>
        <div class="mt-3 mb-3">
            <span class="badge text-bg-primary"><?= e($post["category_name"]) ?></span>
            <span class="text-secondary small ms-2"><?= e(date("F d, Y", strtotime($post["created_at"]))) ?></span>
        </div>
        <h1 class="display-6 fw-bold"><?= e($post["title"]) ?></h1>
        <?php if ($post["image"]): ?>
            <img src="uploads/<?= e($post["image"]) ?>" class="img-fluid rounded my-3 w-100" style="max-height:430px;object-fit:cover" alt="<?= e($post["title"]) ?>">
        <?php endif; ?>
        <div class="fs-5" style="white-space:pre-line"><?= e($post["content"]) ?></div>

        <hr class="my-5">
        <h2 class="h4" id="comments">Comments (<?= count($comments) ?>)</h2>
        <?php if (isset($commentMessages[$commentFlash])): ?>
            <div class="alert alert-success"><?= e($commentMessages[$commentFlash]) ?></div>
        <?php endif; ?>
        <form action="add_comment.php" method="POST" class="card card-body mb-4">
            <input type="hidden" name="post_id" value="<?= (int)$post["id"] ?>">
            <div class="mb-3">
                <label class="form-label" for="name">Your name</label>
                <input class="form-control" id="name" name="name" maxlength="100" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="comment">Comment</label>
                <textarea class="form-control" id="comment" name="comment" rows="3" maxlength="1000" required></textarea>
            </div>
            <button class="btn btn-primary align-self-start">Add Comment</button>
        </form>

        <?php foreach ($comments as $comment): ?>
            <div class="border rounded p-3 mb-2 bg-white">
                <div class="d-flex justify-content-between flex-wrap">
                    <strong><?= e($comment["name"]) ?></strong>
                    <small class="text-secondary"><?= e(date("M d, Y H:i", strtotime($comment["created_at"]))) ?></small>
                </div>
                <p class="mb-0 mt-2"><?= nl2br(e($comment["comment"])) ?></p>
                <div class="mt-3 d-flex gap-2">
                    <a class="btn btn-sm btn-outline-primary" href="edit_comment.php?id=<?= (int)$comment["id"] ?>">Edit</a>
                    <form action="delete_comment.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this comment?')">
                                    <input type="hidden" name="id" value="<?= (int)$comment["id"] ?>">
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$comments): ?><p class="text-secondary">Be the first to comment.</p><?php endif; ?>
    </article>
</div>
<?php require "includes/footer.php"; ?>
