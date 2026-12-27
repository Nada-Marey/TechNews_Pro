<?php
require_once "../config/database.php";
require_once "../includes/functions.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) exit("Invalid post ID.");

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute([":id" => $id]);
$post = $stmt->fetch();
if (!$post) exit("Post not found.");

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$error = "";
$source = $_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : $post;
$form = [
    "title"       => trim($source["title"] ?? ""),
    "content"     => trim($source["content"] ?? ""),
    "category_id" => (int)($source["category_id"] ?? 0),
    "status"      => $source["status"] ?? "published"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($form["title"] === "" || $form["content"] === "" || !$form["category_id"] || !in_array($form["status"], ["published", "draft"], true)) {
        $error = "Please complete all required fields.";
    } else {
        try {
            $image = upload_image($_FILES["image"] ?? null, $post["image"]);
            $update = $pdo->prepare("UPDATE posts SET category_id=:category_id, title=:title, content=:content, image=:image, status=:status WHERE id=:id");
            $update->execute([
                ":category_id" => $form["category_id"],
                ":title"       => $form["title"],
                ":content"     => $form["content"],
                ":image"       => $image,
                ":status"      => $form["status"],
                ":id"          => $id
            ]);
            header("Location: index.php?message=" . urlencode("Post updated successfully."));
            exit;
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

$pageTitle = "Edit Post";
$baseUrl = "../";
require "../includes/header.php";
?>
<h1 class="h2 mb-4">Edit Post</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php $submitLabel = "Update Post"; $currentImage = $post["image"]; ?>
<form method="POST" enctype="multipart/form-data" class="card card-body">
    
    <div class="mb-3"><label class="form-label" for="title">Post Title</label><input class="form-control" id="title" name="title" maxlength="255" required value="<?= e($form["title"]) ?>"></div>
    <div class="mb-3"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id" required><option value=""> Category</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category["id"] ?>" <?= (int)$form["category_id"] === (int)$category["id"] ? "selected" : "" ?>><?= e($category["name"]) ?></option><?php endforeach; ?></select></div>
    <div class="mb-3"><label class="form-label" for="content">Content</label><textarea class="form-control" id="content" name="content" rows="7" required><?= e($form["content"]) ?></textarea></div>
    <div class="mb-3"><label class="form-label" for="image">Image (optional, maximum 2 MB)</label><input class="form-control" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif"></div>
    <div class="mb-3"><label class="form-label" for="status">Post Status</label><select class="form-select" id="status" name="status"><option value="published" <?= $form["status"] === "published" ? "selected" : "" ?>>Published</option><option value="draft" <?= $form["status"] === "draft" ? "selected" : "" ?>>Draft</option></select></div>
    <div><button class="btn btn-primary mx-2"><?= $pageTitle === "Add Post" ? "Add Post" : "Update Post" ?></button><a href="index.php" class="btn btn-secondary">Cancel</a></div>
</form>
<?php require "../includes/footer.php"; ?>
