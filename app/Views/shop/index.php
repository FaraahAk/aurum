<section class="hero-luxury text-center">
    <div class="container">
        <p class="text-gold text-uppercase tracking-wide mb-2">Collection Exclusive 2026</p>
        <h1 class="display-4 font-serif fw-bold mb-3">L'Éclat Éternel de l'Or 18 Carats</h1>
        <p class="lead text-white-50 mx-auto mb-4" style="max-width: 620px;">
            Découvrez nos colliers, boucles d'oreilles, bracelets et bagues façonnés avec passion pour sublimer chaque instant.
        </p>
        <a href="#catalogue" class="btn btn-gold px-4 py-2">Explorer la Collection</a>
    </div>
</section>

<section id="catalogue" class="container py-5">
    <!-- Barre de recherche & filtres AJAX (Chapitre 5) -->
    <div class="card border-gold-subtle shadow-sm p-3 mb-5 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-gold"></i></span>
                    <input type="text" id="filterSearch" class="form-control border-start-0" placeholder="Rechercher un bijou, référence..." oninput="filtrerBijoux()">
                </div>
            </div>
            <div class="col-md-4">
                <select id="filterCat" class="form-select" onchange="filtrerBijoux()">
                    <option value="0">Toutes les catégories</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['code'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex justify-content-md-end align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="filterPromo" onchange="filtrerBijoux()">
                    <label class="form-check-label fw-medium" for="filterPromo">
                        <span class="text-gold">✦</span> Offres & Promotions uniquement
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Grille des produits (mise à jour dynamiquement via fetch JSON) -->
    <div id="catalogue-grid" class="row g-4">
        <?php foreach ($produits as $p): ?>
            <div class="col-md-6 col-lg-3">
                <div class="jewel-card h-100 d-flex flex-column">
                    <div class="jewel-img-wrap">
                        <?php if ($p['en_promotion']): ?>
                            <span class="badge-gold">OFFRE PRIVÉE</span>
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['designation']) ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600'">
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <small class="text-uppercase tracking-wide text-muted"><?= htmlspecialchars($p['categorie_nom']) ?> • <?= htmlspecialchars($p['carat']) ?></small>
                        <h6 class="font-serif fs-5 my-1"><?= htmlspecialchars($p['designation']) ?></h6>
                        <div class="mb-3">
                            <?php if ($p['en_promotion'] && $p['prix_promo']): ?>
                                <span class="text-decoration-line-through text-muted small me-2"><?= number_format($p['prix'], 3, '.', ' ') ?> DT</span>
                                <span class="text-gold fw-bold"><?= number_format($p['prix_promo'], 3, '.', ' ') ?> DT</span>
                            <?php else: ?>
                                <span class="text-gold fw-bold"><?= number_format($p['prix'], 3, '.', ' ') ?> DT</span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-auto d-flex gap-2">
                            <a href="index.php?controller=shop&action=detail&ref=<?= urlencode($p['reference']) ?>" class="btn btn-outline-dark btn-sm flex-grow-1">Détails</a>
                            <?php if ($p['qte_stock'] > 0): ?>
                                <button onclick="majPanier('add', '<?= htmlspecialchars($p['reference']) ?>', 1)" class="btn btn-gold btn-sm" title="Ajouter au panier">
                                    <i class="bi bi-bag-plus"></i>
                                </button>
                            <?php else: ?>
                                <span class="badge bg-secondary align-self-center">Épuisé</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
