<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?controller=shop&action=index" class="text-gold text-decoration-none">Boutique</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($produit['designation']) ?></li>
        </ol>
    </nav>

    <div class="row g-5 align-items-center bg-white p-4 p-md-5 rounded border border-gold-subtle shadow-sm">
        <div class="col-md-6">
            <img src="<?= htmlspecialchars($produit['photo']) ?>" class="img-fluid rounded w-100" style="max-height:460px; object-fit:cover;"
                 onerror="this.src='https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=700'">
        </div>
        <div class="col-md-6">
            <span class="badge bg-obsidian text-gold mb-2"><?= htmlspecialchars($produit['categorie_nom']) ?> • Réf: <?= htmlspecialchars($produit['reference']) ?></span>
            <h1 class="font-serif display-6 fw-bold"><?= htmlspecialchars($produit['designation']) ?></h1>
            <p class="text-muted my-3"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>

            <div class="d-flex gap-4 py-3 border-top border-bottom my-3 small">
                <div><strong>Titrage :</strong> <?= htmlspecialchars($produit['carat']) ?></div>
                <div><strong>Poids :</strong> <?= htmlspecialchars($produit['poids_grammes']) ?> g</div>
                <div><strong>Stock :</strong> <?= (int)$produit['qte_stock'] ?> pièce(s)</div>
            </div>

            <div class="fs-3 my-3">
                <?php if ($produit['en_promotion'] && $produit['prix_promo']): ?>
                    <span class="text-decoration-line-through text-muted fs-5 me-2"><?= number_format($produit['prix'], 3, '.', ' ') ?> DT</span>
                    <span class="text-gold fw-bold"><?= number_format($produit['prix_promo'], 3, '.', ' ') ?> DT</span>
                <?php else: ?>
                    <span class="text-gold fw-bold"><?= number_format($produit['prix'], 3, '.', ' ') ?> DT</span>
                <?php endif; ?>
            </div>

            <?php if ($produit['qte_stock'] > 0): ?>
                <div class="d-flex gap-3 align-items-center mt-4">
                    <input type="number" id="detailQte" class="form-control" style="width:90px;" value="1" min="1" max="<?= (int)$produit['qte_stock'] ?>">
                    <button onclick="majPanier('add', '<?= htmlspecialchars($produit['reference']) ?>', document.getElementById('detailQte').value)" class="btn btn-gold px-4 py-2">
                        <i class="bi bi-bag-plus me-2"></i> Ajouter à mon écrin
                    </button>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mt-3">Ce bijou est actuellement en rupture de stock.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
