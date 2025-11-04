<?php
require __DIR__.'/config.php'; $errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $login=trim($_POST['login']??''); $prenom=trim($_POST['prenom']??''); $nom=trim($_POST['nom']??''); $pass=$_POST['password']??''; $pass2=$_POST['password2']??'';
  if($login===''||$prenom===''||$nom===''||$pass===''||$pass2===''){$errors[]="Tous les champs sont requis.";}
  if($pass!==$pass2){$errors[]="Les mots de passe ne correspondent pas.";}
  if(!$errors){
    $s=$pdo->prepare("SELECT id FROM utilisateurs WHERE login=?"); $s->execute([$login]);
    if($s->fetch()){$errors[]="Ce login est déjà pris.";} else {
      $hash=password_hash($pass,PASSWORD_DEFAULT);
      $s=$pdo->prepare("INSERT INTO utilisateurs (login, prenom, nom, password) VALUES (?,?,?,?)");
      $s->execute([$login,$prenom,$nom,$hash]); redirect('connexion.php');
    }
  }
}
?><?php include __DIR__.'/header.php'; ?>
<section class="card"><h2>Inscription</h2>
<?php if($errors): ?><div class="alert error"><ul><?php foreach($errors as $e){echo '<li>'.htmlspecialchars($e).'</li>'; } ?></ul></div><?php endif; ?>
<form method="post" class="form-grid">
<label>Login <input name="login" value="<?= htmlspecialchars($_POST['login']??'') ?>" required></label>
<label>Prénom <input name="prenom" value="<?= htmlspecialchars($_POST['prenom']??'') ?>" required></label>
<label>Nom <input name="nom" value="<?= htmlspecialchars($_POST['nom']??'') ?>" required></label>
<label>Mot de passe <input type="password" name="password" required></label>
<label>Confirmer le mot de passe <input type="password" name="password2" required></label>
<button class="btn" type="submit">Créer mon compte</button>
</form></section><?php include __DIR__.'/footer.php'; ?>
