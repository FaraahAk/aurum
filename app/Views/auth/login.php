<div class="container py-5" style="max-width:460px;">
    <div class="card p-4 border-gold-subtle shadow-sm">
        <h3 class="font-serif text-center mb-3"><span class="text-gold">✦</span> Connexion</h3>

        <?php if (($_GET['msg'] ?? '') === 'registered'): ?>
            <div class="alert alert-success small">Compte créé avec succès. Connectez-vous ci-dessous.</div>
        <?php elseif (($_GET['msg'] ?? '') === 'login_required'): ?>
            <div class="alert alert-warning small">Veuillez vous connecter pour finaliser votre commande.</div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Adresse e-mail</label>
                <input type="email" name="email" class="form-control" required placeholder="exemple@domaine.tn">
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="mot_de_passe" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-gold w-100 py-2">Se connecter</button>
        </form>
        <p class="text-center small mt-3 mb-0">
            Nouveau client ? <a href="index.php?controller=auth&action=register" class="text-gold">Créer un compte</a>
        </p>
    </div>
</div>
