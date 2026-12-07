<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="font-serif mb-0">Gestion des Bijoux</h2>
    <a href="index.php?controller=admin&action=produitForm" class="btn btn-gold">
        <i class="bi bi-plus-lg"></i> Ajouter un bijou
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Opération effectuée avec succès (<?= htmlspecialchars($_GET['msg']) ?>).
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Photo</th>
                    <th>Réf.</th>
                    <th>Désignation</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($p['photo']) ?>" width="48" height="48" class="rounded object-fit-cover"></td>
                        <td class="fw-bold"><?= htmlspecialchars($p['reference']) ?></td>
                        <td>
                            <?= htmlspecialchars($p['designation']) ?>
                            <?php if ($p['en_promotion']): ?>
                                <span class="badge bg-warning text-dark ms-1">Promo: <?= number_format($p['prix_promo'], 3) ?> DT</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['categorie_nom']) ?></td>
                        <td><?= number_format($p['prix'], 3) ?> DT</td>
                        <td><?= (int)$p['qte_stock'] ?></td>
                        <td>
                            <?= $p['disponible'] ? '<span class="badge bg-success">Disponible</span>' : '<span class="badge bg-secondary">Indisponible</span>' ?>
                        </td>
                        <td class="text-end">
                            <a href="index.php?controller=admin&action=produitForm&ref=<?= urlencode($p['reference']) ?>" class="btn btn-sm btn-warning">Éditer</a>
                            <form action="index.php?controller=admin&action=produitDelete" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce bijou ?');">
                                <input type="hidden" name="reference" value="<?= htmlspecialchars($p['reference']) ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
