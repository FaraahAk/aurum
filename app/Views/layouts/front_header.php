<?php
$cartCount = 0;
foreach ($_SESSION['panier'] ?? [] as $it) {
    $cartCount += $it['qte'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Aurum Bijoux') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/luxury.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<div class="bg-obsidian text-center py-1 small text-gold tracking-wide">
    OR MASSIF 18 CARATS CERTIFIÉ • LIVRAISON SÉCURISÉE EN TUNISIE
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom border-gold-subtle py-3">
    <div class="container">
        <a class="navbar-brand font-serif fs-2 fw-bold tracking-brand" href="index.php?controller=shop&action=index">
            <span class="text-gold">✦</span> AURUM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navFront">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navFront">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="index.php?controller=shop&action=index">Collections</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=shop&action=index#catalogue" onclick="filtrerParCategorie(1)">Colliers</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=shop&action=index#catalogue" onclick="filtrerParCategorie(2)">Boucles d'oreilles</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=shop&action=index#catalogue" onclick="filtrerParCategorie(3)">Bracelets</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=shop&action=index#catalogue" onclick="filtrerParCategorie(4)">Bagues</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="index.php?controller=admin&action=produits" class="btn btn-sm btn-dark">Back Office</a>
                    <?php else: ?>
                        <a href="index.php?controller=shop&action=mesCommandes" class="text-decoration-none text-dark small">
                            <i class="bi bi-person-check text-gold"></i> <?= htmlspecialchars($_SESSION['user']['nom']) ?>
                        </a>
                    <?php endif; ?>
                    <a href="index.php?controller=auth&action=logout" class="btn btn-sm btn-outline-secondary" title="Déconnexion">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                <?php else: ?>
                    <a href="index.php?controller=auth&action=login" class="text-decoration-none text-dark small">Connexion</a>
                    <a href="index.php?controller=auth&action=register" class="btn btn-sm btn-outline-dark">Inscription</a>
                <?php endif; ?>

                <a href="index.php?controller=shop&action=panier" class="btn btn-gold btn-sm position-relative px-3">
                    <i class="bi bi-bag"></i> Panier
                    <span id="cart-count" class="badge rounded-pill bg-dark text-gold ms-1"><?= $cartCount ?></span>
                </a>
            </div>
        </div>
    </div>
</nav>
<main class="flex-grow-1">
