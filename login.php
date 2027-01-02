<?php
session_start();

$conn = new
PDO(getenv("VAPVAP_DATABASE_URL"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$email = trim($_POST["email"] ?? "");
$motdepasse = $_POST["motdepasse"] ?? "";



$connecte = false;


$conn = new PDO(
     "pgsql:" .
preg_replace('/^postgres(ql)?:\/\//',
'',getenv("VAPVAP_DATABASE_URL)),
null,
null,
[PDO::ATTR_ERRMODE =>
PDO::ERRMODE_EXCEPTION]);

$email = $_POST['email'];
$motdepasse = $_POST['motdepasse'];

$stmt = $conn->prepare("SELECT * utilisateur WHERE email = :email And motdepasse =:motdepasse");

$stmt->execute([':email => $email, ':motdepasse' => $motdepasse]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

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
