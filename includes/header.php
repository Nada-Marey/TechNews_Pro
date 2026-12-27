<?php
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "TechNews Pro";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | TechNews Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $baseUrl ?? "" ?>index.php">TechNews Pro</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?? "" ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?? "" ?>admin/index.php">Admin</a></li>
            </ul>
            <form class="d-flex" method="GET" action="<?= $baseUrl ?? "" ?>search.php">
                <input class="form-control me-2" type="search" name="q" placeholder="Search news..." value="<?= e($_GET["q"] ?? "") ?>">
                <button class="btn btn-outline-light" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>
<main class="container py-4">
