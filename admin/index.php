<?php
require_once "../config/database.php";
require_once "../includes/functions.php";

$posts = $pdo->query(
    "SELECT posts.*, categories.name AS category_name
     FROM posts INNER JOIN categories ON posts.category_id = categories.id
     ORDER BY posts.created_at DESC"
)->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$pageTitle = "Admin Dashboard";
$baseUrl = "../";
require "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div><h1 class="h2 mb-1">Admin Dashboard</h1><p class="text-secondary mb-0">Manage news posts and categories.</p></div>
    <a href="create_post.php" class="btn btn-primary">+ Add New Post</a>
</div>
<?php if (isset($_GET["message"])): ?><div class="alert alert-success"><?= e($_GET["message"]) ?></div><?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card card-body"><span class="text-secondary">Total Posts</span><strong class="display-6"><?= count($posts) ?></strong></div></div>
    <div class="col-md-6"><div class="card card-body"><span class="text-secondary">Categories</span><strong class="display-6"><?= count($categories) ?></strong></div></div>
</div>

<div class="card mb-4">
    <div class="card-header fw-bold">All Posts</div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= e($post["title"]) ?></td>
                    <td><?= e($post["category_name"]) ?></td>
                    <td><span class="badge <?= $post["status"] === "published" ? "text-bg-success" : "text-bg-secondary" ?>"><?= e($post["status"]) ?></span></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="edit_post.php?id=<?= (int)$post["id"] ?>">Edit</a>
                        <form action="delete_post.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                            <input type="hidden" name="id" value="<?= (int)$post["id"] ?>">
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$posts): ?><tr><td colspan="4" class="text-center">No posts yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header fw-bold">Categories</div>
    <div class="card-body">
        <form action="add_category.php" method="POST" class="row g-2 mb-3">
            <div class="col-sm-8"><input class="form-control" name="name" maxlength="100" placeholder="New category name" required></div>
            <div class="col-sm-4"><button class="btn btn-success w-100">Add Category</button></div>
        </form>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($categories as $category): ?>
                <span class="badge text-bg-light border text-dark p-2"><?= e($category["name"]) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require "../includes/footer.php"; ?>
