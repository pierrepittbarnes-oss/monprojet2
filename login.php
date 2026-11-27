<?php
session_start();

$fichier = "utilisateurs.json";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$email = trim($_POST["email"] ?? "");
$motdepasse = $_POST["motdepasse"] ?? "";

$utilisateurs = json_decode(file_get_contents($fichier), true) ?? [];

$connecte = false;

foreach ($utilisateurs as $utilisateur) {

 if ($utilisateur['email'] == $email &&
      password_verify($motdepasse, $utilisateur['motdepasse'])) {

$_SESSION['email'] = $email;
        $connecte = true;
        break;
   }
 }

 if ($connecte) {
    header("Location: home.php");
   exit;
} else {
    echo "Email ou mot de passe incorrect";
}
}
?>

<form method="POST">
<input type="email" name="email" placeholder="Votre email" required> 
<input type="password" name="motdepasse" placeholder="votre mot de passe" required>
<button type="submit"> se connecter</button> 
</form>