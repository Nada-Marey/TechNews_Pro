<?php
require_once "config/database.php";
require_once "includes/functions.php";

$categoryId = filter_input(INPUT_GET, "category", FILTER_VALIDATE_INT);
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT posts.*, categories.name AS category_name
        FROM posts INNER JOIN categories ON posts.category_id = categories.id
        WHERE posts.status = 'published'";
$params = [];

if ($categoryId) {
    $sql .= " AND posts.category_id = :category_id";
    $params[":category_id"] = $categoryId;
}
$sql .= " ORDER BY posts.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$pageTitle = "Latest Technology News";
$baseUrl = "";
require "includes/header.php";
?>
<section class="p-4 p-md-5 mb-4 text-white rounded-3 bg-primary">
    <div class="col-lg-8">
        <h1 class="display-5 fw-bold">Technology moves fast. Stay informed.</h1>
        <p class="lead mb-0">Read the latest news about programming, technology and artificial intelligence.</p>
    </div>
</section>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-sm <?= !$categoryId ? "btn-dark" : "btn-outline-dark" ?>" href="index.php">All News</a>
    <?php foreach ($categories as $category): ?>
        <a class="btn btn-sm <?= $categoryId == $category["id"] ? "btn-dark" : "btn-outline-dark" ?>"
           href="index.php?category=<?= (int)$category["id"] ?>"><?= e($category["name"]) ?></a>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h3 mb-0">Latest Posts</h2>
    <span class="text-secondary"><?= count($posts) ?> post(s)</span>
</div>

<div class="row g-4">
<?php if ($posts): ?>
    <?php foreach ($posts as $post): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <?php if ($post["image"]): ?>
                    <img src="uploads/<?= e($post["image"]) ?>" class="card-img-top" alt="<?= e($post["title"]) ?>" style="height:210px;object-fit:cover">
                <?php else: ?>
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center" style="height:210px">
                        <span class="text-secondary">No image available</span>
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-primary align-self-start mb-2"><?= e($post["category_name"]) ?></span>
                    <h3 class="h5"><?= e($post["title"]) ?></h3>
                    <p class="text-secondary small"><?= e(date("M d, Y", strtotime($post["created_at"]))) ?></p>
                    <p><?= e(mb_strimwidth(strip_tags($post["content"]), 0, 115, "...")) ?></p>
                    <a class="btn btn-primary mt-auto" href="post.php?id=<?= (int)$post["id"] ?>">Read More</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12"><div class="alert alert-info">No published posts found.</div></div>
<?php endif; ?>
</div>
<?php require "includes/footer.php"; ?>
