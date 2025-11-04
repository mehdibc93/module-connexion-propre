<?php require __DIR__.'/config.php'; ?><?php include __DIR__.'/header.php'; ?>
<section class="card"><h2>Bienvenue</h2>
<p>Inscription, connexion, modification de profil et administration.</p>
<?php if(is_logged_in()): ?><p>Connecté en tant que <strong><?= htmlspecialchars($_SESSION['user']['login']) ?></strong>.</p>
<?php else: ?><p><a class="btn" href="inscription.php">Créer un compte</a> <a class="btn outline" href="connexion.php">Se connecter</a></p><?php endif; ?>
</section><?php include __DIR__.'/footer.php'; ?>
