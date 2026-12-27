<?php
require_once "config/database.php";
require_once "includes/functions.php";

$query = trim($_GET["q"] ?? "");
$posts = [];

if ($query !== "") {
    $stmt = $pdo->prepare(
        "SELECT posts.*, categories.name AS category_name
         FROM posts INNER JOIN categories ON posts.category_id = categories.id
         WHERE posts.status = 'published'
         AND (posts.title LIKE :title OR posts.content LIKE :content)
         ORDER BY posts.created_at DESC"
    );
    $stmt->execute([
        ":title" => "%" . $query . "%",
        ":content" => "%" . $query . "%"
    ]);
    $posts = $stmt->fetchAll();
}

$pageTitle = "Search";
$baseUrl = "";
require "includes/header.php";
?>
<h1 class="h2 mb-3">Search Results</h1>
<p class="text-secondary">Search term: <strong><?= e($query) ?></strong></p>
<div class="row g-3">
<?php foreach ($posts as $post): ?>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <span class="badge text-bg-primary"><?= e($post["category_name"]) ?></span>
                <h2 class="h5 mt-2"><?= e($post["title"]) ?></h2>
                <p><?= e(mb_strimwidth(strip_tags($post["content"]), 0, 150, "...")) ?></p>
                <a href="post.php?id=<?= (int)$post["id"] ?>" class="btn btn-sm btn-primary">Read More</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php if ($query === ""): ?>
    <div class="alert alert-info">Enter a word in the search box.</div>
<?php elseif (!$posts): ?>
    <div class="alert alert-warning">No matching posts were found.</div>
<?php endif; ?>
<?php require "includes/footer.php"; ?>
