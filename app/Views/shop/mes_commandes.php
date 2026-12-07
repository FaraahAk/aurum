<div class="container py-5">
    <h2 class="font-serif mb-4"><span class="text-gold">✦</span> Historique de mes commandes</h2>

    <?php if (($_GET['msg'] ?? '') === 'ok'): ?>
        <div class="alert alert-success">
            Votre commande <strong>#<?= htmlspecialchars($_GET['id'] ?? '') ?></strong> a bien été enregistrée ! Vous recevrez un e-mail dès sa validation par notre équipe.
        </div>
    <?php endif; ?>

    <?php if (empty($commandes)): ?>
        <p class="text-muted">Vous n'avez pas encore passé de commande.</p>
    <?php else: ?>
        <?php foreach ($commandes as $cmd): ?>
            <div class="card mb-3 border-gold-subtle shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Commande #<?= $cmd['id'] ?></strong> — <small class="text-muted"><?= $cmd['date_commande'] ?></small>
                    </div>
                    <div>
                        <?php if ($cmd['statut'] === 'validee'): ?>
                            <span class="badge bg-success">Validée • Livraison prévue le <?= htmlspecialchars($cmd['date_livraison']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">En attente de validation</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="mb-2">
                        <?php foreach ($cmd['lignes'] as $l): ?>
                            <li><?= htmlspecialchars($l['designation']) ?> × <?= $l['quantite'] ?> (<?= number_format($l['prix_unitaire'], 3, '.', ' ') ?> DT)</li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="text-end fw-bold text-gold">Total : <?= number_format($cmd['total'], 3, '.', ' ') ?> DT</div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
