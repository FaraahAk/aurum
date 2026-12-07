<div class="container py-5">
    <h2 class="font-serif mb-4"><span class="text-gold">✦</span> Votre Panier</h2>

    <?php if (empty($panier)): ?>
        <div class="text-center bg-white p-5 rounded border border-gold-subtle">
            <i class="bi bi-bag-x display-3 text-muted"></i>
            <h4 class="font-serif mt-3">Votre écrin est actuellement vide</h4>
            <p class="text-muted">Parcourez nos créations en or 18K pour trouver votre coup de cœur.</p>
            <a href="index.php?controller=shop&action=index" class="btn btn-gold mt-2">Découvrir les bijoux</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-gold-subtle shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Bijou</th>
                                    <th>Prix unitaire</th>
                                    <th style="width:130px;">Quantité</th>
                                    <th>Montant</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($panier as $ref => $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= htmlspecialchars($item['photo']) ?>" width="60" height="60" class="rounded object-fit-cover"
                                                     onerror="this.src='https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=200'">
                                                <div>
                                                    <div class="fw-semibold"><?= htmlspecialchars($item['designation']) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($ref) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= number_format($item['prix'], 3, '.', ' ') ?> DT</td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm" value="<?= $item['qte'] ?>"
                                                   min="1" max="<?= $item['stock_max'] ?>"
                                                   onchange="majPanier('update', '<?= htmlspecialchars($ref) ?>', this.value)">
                                        </td>
                                        <td class="fw-bold text-gold"><?= number_format($item['prix'] * $item['qte'], 3, '.', ' ') ?> DT</td>
                                        <td>
                                            <button onclick="majPanier('remove', '<?= htmlspecialchars($ref) ?>')" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-gold p-4 bg-white shadow-sm">
                    <h5 class="font-serif border-bottom pb-3">Récapitulatif</h5>
                    <div class="d-flex justify-content-between my-2">
                        <span>Livraison assurée</span>
                        <span class="text-success fw-medium">Offerte</span>
                    </div>
                    <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3 mt-3">
                        <span>Total TTC</span>
                        <span class="text-gold"><?= number_format($total, 3, '.', ' ') ?> DT</span>
                    </div>

                    <?php if (isset($_SESSION['user'])): ?>
                        <form action="index.php?controller=shop&action=commander" method="post" class="mt-4">
                            <button type="submit" class="btn btn-gold w-100 py-2 fw-semibold">Valider ma commande</button>
                        </form>
                    <?php else: ?>
                        <a href="index.php?controller=auth&action=login&msg=login_required" class="btn btn-dark w-100 mt-4">
                            Se connecter pour commander
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
