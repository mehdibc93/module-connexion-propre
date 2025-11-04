<?php
require __DIR__.'/config.php'; $errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $login=trim($_POST['login']??''); $pass=$_POST['password']??'';
  if($login===''||$pass===''){ $errors[]="Login et mot de passe requis."; }
  else {
    $s=$pdo->prepare("SELECT * FROM utilisateurs WHERE login=?"); $s->execute([$login]); $u=$s->fetch();
    if(!$u){ $errors[]="Identifiants invalides."; }
    else {
      $stored=$u['password']; $ok=password_verify($pass,$stored);
      if(!$ok && hash_equals($stored,$pass)){
        $ok=true; $new=password_hash($pass,PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE utilisateurs SET password=? WHERE id=?")->execute([$new,$u['id']]);
      }
      if($ok){
        $_SESSION['user']=['id'=>(int)$u['id'],'login'=>$u['login'],'prenom'=>$u['prenom'],'nom'=>$u['nom']];
        redirect('index.php');
      } else { $errors[]="Identifiants invalides."; }
    }
  }
}
?><?php include __DIR__.'/header.php'; ?>
<section class="card"><h2>Connexion</h2>
<?php if($errors): ?><div class="alert error"><ul><?php foreach($errors as $e){echo '<li>'.htmlspecialchars($e).'</li>'; } ?></ul></div><?php endif; ?>
<form method="post" class="form-grid">
<label>Login <input name="login" value="<?= htmlspecialchars($_POST['login']??'') ?>" required></label>
<label>Mot de passe <input type="password" name="password" required></label>
<button class="btn" type="submit">Se connecter</button>
</form></section><?php include __DIR__.'/footer.php'; ?>
