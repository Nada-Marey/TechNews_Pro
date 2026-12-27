<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function upload_image($file, $oldImage = "") {
    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) return $oldImage;
    if ($file["error"] !== UPLOAD_ERR_OK) throw new RuntimeException("An error occurred while uploading the image.");
    if ($file["size"] > 2 * 1024 * 1024) throw new RuntimeException("Image size must not exceed 2 MB.");
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!in_array($extension, ["jpg", "jpeg", "png", "webp", "gif"], true)) {
        throw new RuntimeException("Upload an image with JPG, PNG, WEBP, or GIF extension.");
    }
    if ($extension === "jpeg") $extension = "jpg";
    $filename = uniqid("img_", true) . "." . $extension;
    $destination = __DIR__ . "/../uploads/" . $filename;
    if (!move_uploaded_file($file["tmp_name"], $destination)) throw new RuntimeException("Unable to save the image.");
    if ($oldImage) delete_image($oldImage);
    return $filename;
}
function delete_image($filename) {
    if ($filename) {
        $path = __DIR__ . "/../uploads/" . basename($filename);
        if (is_file($path)) unlink($path);
    }
}
