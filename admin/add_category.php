<?php
require_once "../config/database.php";
require_once "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
if ($name !== "" && mb_strlen($name) <= 100) {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
    try {
        $stmt->execute([":name" => $name]);
    } catch (PDOException $e) {
    }
}
header("Location: index.php?message=" . urlencode("Category request completed."));
exit;
