<div class="card shadow-sm p-4 mx-auto" style="max-width:750px;">
    <h3 class="font-serif mb-4"><?= $produit ? 'Modifier le bijou' : 'Ajouter un nouveau bijou' ?></h3>

    <form action="index.php?controller=admin&action=produitSave" method="post" enctype="multipart/form-data">
        <input type="hidden" name="is_edit" value="<?= $produit ? '1' : '0' ?>">

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Référence *</label>
                <input type="text" name="reference" class="form-control" required
                       value="<?= htmlspecialchars($produit['reference'] ?? '') ?>" <?= $produit ? 'readonly' : '' ?>>
            </div>
            <div class="col-md-8">
                <label class="form-label">Désignation *</label>
                <input type="text" name="designation" class="form-control" required
                       value="<?= htmlspecialchars($produit['designation'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Catégorie *</label>
                <select name="code_categorie" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['code'] ?>" <?= (($produit['code_categorie'] ?? '') == $c['code']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Titrage (Carats)</label>
                <input type="text" name="carat" class="form-control" value="<?= htmlspecialchars($produit['carat'] ?? '18K') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Poids (g)</label>
                <input type="number" step="0.01" name="poids_grammes" class="form-control" value="<?= htmlspecialchars($produit['poids_grammes'] ?? '4.50') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Prix (DT) *</label>
                <input type="number" step="0.001" name="prix" class="form-control" required value="<?= htmlspecialchars($produit['prix'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Prix Promo (DT)</label>
                <input type="number" step="0.001" name="prix_promo" class="form-control" value="<?= htmlspecialchars($produit['prix_promo'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Quantité en stock *</label>
                <input type="number" name="qte_stock" class="form-control" required value="<?= htmlspecialchars($produit['qte_stock'] ?? '5') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Image (URL externe)</label>
                <input type="text" name="photo_url" class="form-control" value="<?= htmlspecialchars($produit['photo'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ou uploader une photo locale</label>
                <input type="file" name="photo_file" class="form-control" accept="image/*">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex gap-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="disponible" id="disp" <?= ($produit['disponible'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="disp">Bijou disponible à la vente</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="en_promotion" id="promo" <?= ($produit['en_promotion'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="promo">En promotion</label>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
            <a href="index.php?controller=admin&action=produits" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-gold px-4">Enregistrer</button>
        </div>
    </form>
</div>
