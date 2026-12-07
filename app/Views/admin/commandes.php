<h2 class="font-serif mb-4">Suivi des Commandes Clients</h2>

<?php if (($_GET['msg'] ?? '') === 'validee'): ?>
    <div class="alert alert-success">Commande validée et e-mail de confirmation envoyé au client !</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#ID</th>
                    <th>Client</th>
                    <th>Articles commandés</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Validation & Livraison</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $cmd): ?>
                    <tr>
                        <td class="fw-bold">#<?= $cmd['id'] ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($cmd['client_nom']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($cmd['client_email']) ?> • <?= htmlspecialchars($cmd['telephone']) ?></small>
                        </td>
                        <td class="small">
                            <?php foreach ($cmd['lignes'] as $l): ?>
                                <div>• <?= htmlspecialchars($l['designation']) ?> (×<?= $l['quantite'] ?>)</div>
                            <?php endforeach; ?>
                        </td>
                        <td class="fw-bold text-gold"><?= number_format($cmd['total'], 3) ?> DT</td>
                        <td>
                            <?php if ($cmd['statut'] === 'validee'): ?>
                                <span class="badge bg-success">Validée (<?= $cmd['date_livraison'] ?>)</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">En attente</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="index.php?controller=admin&action=validerCommande" method="post" class="d-flex gap-2">
                                <input type="hidden" name="id" value="<?= $cmd['id'] ?>">
                                <input type="hidden" name="client_email" value="<?= htmlspecialchars($cmd['client_email']) ?>">
                                <input type="hidden" name="client_nom" value="<?= htmlspecialchars($cmd['client_nom']) ?>">
                                <input type="date" name="date_livraison" class="form-control form-control-sm" required
                                       value="<?= $cmd['date_livraison'] ?? date('Y-m-d', strtotime('+3 days')) ?>">
                                <button type="submit" class="btn btn-sm btn-gold text-nowrap">
                                    <i class="bi bi-envelope-check"></i> Valider
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
