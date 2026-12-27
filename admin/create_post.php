<?php
require_once "../config/database.php";
require_once "../includes/functions.php";

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error = "";

$form = [
    "title"       => trim($_POST["title"] ?? ""),
    "content"     => trim($_POST["content"] ?? ""),
    "category_id" => (int)($_POST["category_id"] ?? 0),
    "status"      => $_POST["status"] ?? "published"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($form["title"] === "" || $form["content"] === "" || !$form["category_id"] || !in_array($form["status"], ["published", "draft"], true)) {
        $error = "Please complete all required fields.";
    } else {
        try {
            $image = upload_image($_FILES["image"] ?? null);
            $stmt = $pdo->prepare("INSERT INTO posts (category_id, title, content, image, status) VALUES (:category_id, :title, :content, :image, :status)");
            $stmt->execute([
                ":category_id" => $form["category_id"],
                ":title"       => $form["title"],
                ":content"     => $form["content"],
                ":image"       => $image,
                ":status"      => $form["status"]
            ]);
            header("Location: index.php?message=" . urlencode("Post added successfully."));
            exit;
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

$pageTitle = "Add Post";
$baseUrl = "../";
require "../includes/header.php";
?>
<h1 class="h2 mb-4">Add New Post</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$categories): ?>
    <div class="alert alert-warning">Add a category first.</div>
<?php else: ?>
    <form method="POST" enctype="multipart/form-data" class="card card-body">
    
    <div class="mb-3"><label class="form-label" for="title">Post Title</label><input class="form-control" id="title" name="title" maxlength="255" required value="<?= e($form["title"]) ?>"></div>
    <div class="mb-3"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id" required><option value="">اختر Category</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category["id"] ?>" <?= (int)$form["category_id"] === (int)$category["id"] ? "selected" : "" ?>><?= e($category["name"]) ?></option><?php endforeach; ?></select></div>
    <div class="mb-3"><label class="form-label" for="content">Content</label><textarea class="form-control" id="content" name="content" rows="7" required><?= e($form["content"]) ?></textarea></div>
    <div class="mb-3"><label class="form-label" for="image">Image (optional, maximum 2 MB)</label><input class="form-control" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif"></div>
    <div class="mb-3"><label class="form-label" for="status">Post Status</label><select class="form-select" id="status" name="status"><option value="published" <?= $form["status"] === "published" ? "selected" : "" ?>>Published</option><option value="draft" <?= $form["status"] === "draft" ? "selected" : "" ?>>Draft</option></select></div>
    <div><button class="btn btn-primary"><?= $pageTitle === "Add Post" ? "Add Post" : "Update Post" ?></button><a href="index.php" class="btn btn-secondary">Cancel</a></div>
</form>
<?php endif; ?>
<?php require "../includes/footer.php"; ?>
