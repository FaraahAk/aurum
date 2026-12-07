<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Back Office — Aurum') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/luxury.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-obsidian border-bottom border-gold py-3">
    <div class="container">
        <a class="navbar-brand font-serif fs-3" href="index.php?controller=admin&action=produits">
            <span class="text-gold">✦</span> AURUM <span class="badge bg-gold text-dark fs-6 ms-2">ADMIN</span>
        </a>
        <div class="navbar-nav me-auto ms-4 gap-3">
            <a class="nav-link" href="index.php?controller=admin&action=produits"><i class="bi bi-gem"></i> Bijoux</a>
            <a class="nav-link" href="index.php?controller=admin&action=categories"><i class="bi bi-tags"></i> Catégories</a>
            <a class="nav-link" href="index.php?controller=admin&action=commandes"><i class="bi bi-truck"></i> Commandes</a>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?controller=shop&action=index" class="btn btn-outline-light btn-sm">Voir la Boutique</a>
            <a href="index.php?controller=auth&action=logout" class="btn btn-gold btn-sm">Déconnexion</a>
        </div>
    </div>
</nav>
<main class="container py-4">
