<?php
require __DIR__.'/config.php'; if(!is_logged_in()) redirect('connexion.php');
$errors=[]; $success=null;
$s=$pdo->prepare("SELECT * FROM utilisateurs WHERE id=?"); $s->execute([$_SESSION['user']['id']]); $u=$s->fetch();
if(!$u){ session_destroy(); redirect('connexion.php'); }
if($_SERVER['REQUEST_METHOD']==='POST'){
  $login=trim($_POST['login']??''); $prenom=trim($_POST['prenom']??''); $nom=trim($_POST['nom']??''); $pass=$_POST['password']??''; $pass2=$_POST['password2']??'';
  if($login===''||$prenom===''||$nom===''){ $errors[]="Login, prénom et nom sont requis."; }
  if($login!==$u['login']){ $c=$pdo->prepare("SELECT id FROM utilisateurs WHERE login=? AND id<>?"); $c->execute([$login,$u['id']]); if($c->fetch()) $errors[]="Ce login est déjà utilisé."; }
  if(($pass!==''||$pass2!=='') && $pass!==$pass2){ $errors[]="Les mots de passe ne correspondent pas."; }
  if(!$errors){
    if($pass!==''){ $hash=password_hash($pass,PASSWORD_DEFAULT); $pdo->prepare("UPDATE utilisateurs SET login=?, prenom=?, nom=?, password=? WHERE id=?")->execute([$login,$prenom,$nom,$hash,$u['id']]); }
    else { $pdo->prepare("UPDATE utilisateurs SET login=?, prenom=?, nom=? WHERE id=?")->execute([$login,$prenom,$nom,$u['id']]); }
    $_SESSION['user']['login']=$login; $_SESSION['user']['prenom']=$prenom; $_SESSION['user']['nom']=$nom;
    $s=$pdo->prepare("SELECT * FROM utilisateurs WHERE id=?"); $s->execute([$_SESSION['user']['id']]); $u=$s->fetch();
    $success="Profil mis à jour.";
  }
}
?><?php include __DIR__.'/header.php'; ?>
<section class="card"><h2>Mon profil</h2>
<?php if($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if($errors): ?><div class="alert error"><ul><?php foreach($errors as $e){echo '<li>'.htmlspecialchars($e).'</li>'; } ?></ul></div><?php endif; ?>
<form method="post" class="form-grid">
<label>Login <input name="login" value="<?= htmlspecialchars($u['login']) ?>" required></label>
<label>Prénom <input name="prenom" value="<?= htmlspecialchars($u['prenom']) ?>" required></label>
<label>Nom <input name="nom" value="<?= htmlspecialchars($u['nom']) ?>" required></label>
<hr class="sep">
<label>Nouveau mot de passe (optionnel) <input type="password" name="password"></label>
<label>Confirmer le nouveau mot de passe <input type="password" name="password2"></label>
<button class="btn" type="submit">Enregistrer</button>
</form></section><?php include __DIR__.'/footer.php'; ?>
