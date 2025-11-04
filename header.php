<?php
?><!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Site</title><meta name="viewport" content="width=device-width, initial-scale=1"><link href="styles.css" rel="stylesheet"></head><body>
<header class="site-header"><div class="container"><h1>Site</h1><nav>
<a href="index.php">Accueil</a>
<?php if(!is_logged_in()): ?>
<a href="inscription.php">Inscription</a><a href="connexion.php">Connexion</a>
<?php else: ?>
<a href="profil.php">Mon profil</a><?php if(is_admin()): ?><a href="admin.php">Admin</a><?php endif; ?><a href="logout.php">Déconnexion</a>
<?php endif; ?>
</nav></div></header><main class="container">
