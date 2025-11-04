<?php
require __DIR__.'/config.php'; if(!is_admin()) redirect('index.php');
$rows=$pdo->query("SELECT id, login, prenom, nom, password, created_at FROM utilisateurs ORDER BY id ASC")->fetchAll();
?><?php include __DIR__.'/header.php'; ?>
<section class="card"><h2>Administration</h2>
<div class="table-scroll"><table class="table"><thead><tr><th>ID</th><th>Login</th><th>Prénom</th><th>Nom</th><th>Mot de passe (hash)</th><th>Créé le</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= htmlspecialchars($r['login']) ?></td><td><?= htmlspecialchars($r['prenom']) ?></td><td><?= htmlspecialchars($r['nom']) ?></td><td><code class="truncate"><?= htmlspecialchars($r['password']) ?></code></td><td><?= htmlspecialchars($r['created_at']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></section><?php include __DIR__.'/footer.php'; ?>
