<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h4 class="font-serif mb-3"><?= $editCat ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h4>
            <form action="index.php?controller=admin&action=categorieSave" method="post">
                <input type="hidden" name="code" value="<?= $editCat['code'] ?? '' ?>">
                <div class="mb-3">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($editCat['nom'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editCat['description'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-gold w-100">Enregistrer</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Code</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td><?= $c['code'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($c['nom']) ?></td>
                            <td class="small text-muted"><?= htmlspecialchars($c['description']) ?></td>
                            <td class="text-end">
                                <a href="index.php?controller=admin&action=categories&edit=<?= $c['code'] ?>" class="btn btn-sm btn-warning">Éditer</a>
                                <form action="index.php?controller=admin&action=categorieDelete" method="post" class="d-inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    <input type="hidden" name="code" value="<?= $c['code'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
