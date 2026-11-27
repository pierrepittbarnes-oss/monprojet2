<?php
session_start();
var_dump(function_exists('file_exists'));
$fichier = "utilisateurs.json";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$nom= htmlspecialchars(trim($_POST["nom"]));
$email= filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL);
$motdepasse = $_POST["motdepasse"] ?? "";
$confirmation =$_POST["confirmation"] ?? "";

if (!$email) {
   die("Adresse email invalidate");
   }
   
   if ($motdepasse !== $confirmation) {
       die("Les mots de passe  ne correspondent pas");
	   }
	   
	   $utilisateurs=[];
 if (is_file($fichier)) {
	   $utilisateurs = json_decode(file_get_contents($fichier), true) ??[];
	   }
	    foreach ($utilisateurs as $u) {
		  if ($u["email"] === $email) {
		   die("Cet email existe deja");
		   }
        }
   $utilisateurs[] = [
    "nom" => $nom,
    "email" => $email,
    "motdepasse" => password_hash($motdepasse, PASSWORD_DEFAULT)
 ];
  file_put_contents($fichier,json_encode($utilisateurs,JSON_PRETTY_PRINT));
 echo "Compte cree avec succes !";
 header("Location: home.php");
 exit;
}
?>
<h2>Vapvap</h2>
<div class="connexion">
<form action="login.php" method="POST">
<input type="email" name="email" placeholder="Adresse email">
<input type="password" name="password" placeholder="Mot de passe" required>
<button type="submit">Login</button>
</form>
</div>

   <h2>Créer un compte Vapvap</h2>
   <form method ="POST">
<input type="text" name="nom" placeholder="nom complet" required>
<br><br>
<input type="email" name="email" placeholder="adresse email " required>
<br><br>
<input type="password" name="motdepasse" placeholder="motdepasse" required>
<br><br>
<input type="password" name="confirmation" placeholder="confirmer mot de passe" required>
<button type="submit">Créer mon compte</button>
</form>
