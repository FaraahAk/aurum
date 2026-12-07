<div class="container py-5" style="max-width:520px;">
    <div class="card p-4 border-gold-subtle shadow-sm">
        <h3 class="font-serif text-center mb-3"><span class="text-gold">✦</span> Créer un compte client</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nom complet</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Adresse e-mail</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Adresse de livraison</label>
                <textarea name="adresse" class="form-control" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="mot_de_passe" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2">S'inscrire</button>
        </form>
    </div>
</div>
