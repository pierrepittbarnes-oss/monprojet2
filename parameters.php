<?php
session_start();
$profils = json_decode(
	file_get_contents(__DIR__ . "/Photoprofil.json"),
	true
);
$email = $_SESSION['email'] ?? '';
$photo = $profils[$email]['photo'] ?? '';
?>

<div class="profil-container">
	<div class="bouton-profil">
	   <?php if ($photo): ?>
	        <img src="<?php echo htmlspecialchars($photo); ?>">
       <?php else: ?> 
           +
       <?php endif; ?>
            </div>
</div>
       

$email = $_SESSION['email'] ?? '';
if (isset($_FILES["photo"])) {
	move_uploaded_file($_FILES["photo"]["tmp_name"], "photos/" . $_FILES["photo"]["name"]);
	
}
$fichier = 'profil.json';

$profils = json_decode(file_get_contents($fichier),true) ?? [];


if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
	$dossier = "photos/";
	if (!is_dir($dossier)) {
		mkdir($dossier, 0777,true);
	}
	$extension = strtolower(pathinfo($_FILES["photo"] ["name"], PATHINFO_EXTENSION));
	$nomPhoto = md5($_SESSION["email"]) . "." . $extension;
	$destination = $dossier . $nomPhoto;
	if (move_uploaded_file($_FILES["photo"]["tmp_name"], $destination)) {
		$profils = json_decode(file_get_contents("profil.json"), true) ?? [];
		
		$profils[$_SESSION["email"]]["photo"] = $destination;
		
		file_put_contents("profil.json" , json_encode($profils, JSON_PRETTY_PRINT));
	}
}

$fichier = "utilisateurs.json";
$utilisateurs = json_decode(file_get_contents($fichier), true) ?? [];
$email = $_SESSION['email'] ?? '';
$nomActuel = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nouveauNom = "";
	$nouveauNom = trim((string)($_POST['nom_profil'] ?? ''));

	$fichierProfil = "profil.json";
	$profils = json_decode(file_get_contents($fichierProfil), true) ?? [];	
	$profils[$_SESSION["email"]]["nom_profil"] = $nouveauNom;
	file_put_contents($fichierProfil, Json_encode($profils, JSON_PRETTY_PRINT));

file_put_contents(
$fichierProfil,
json_encode($profils, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

foreach ($utilisateurs as &$u) {
if (($u["email"] ?? '') === $email) {
  $u["nom_profil"] = $nouveauNom;
     break;
    }
  }
  unset($u);
  file_put_contents(
  $fichier,
  json_encode($utilisateurs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
  );
}
  
 //header("Location: parameters.php");
  //exit;
  
  foreach ($utilisateurs as $u) {
   if (($u ["email"] ?? '') === $email) {
   $nomActuel = $u["nom_profil"] ?? "";
   break;
   }
 }
?>
<form action="profil.php" method="POST" enctype="multipart/form-data">
<div class="profil-container">
<label for="photo" class="bouton-profil">
	<span>+</span>
</label>
	<input type="file" id="photo" name="photo" accept="image/*" hidden> </div> <button type="submit">Enregistrer</button> </form>

<div class="profil">
<div class="rond-profil">
<form method="POST" enctype="multipart/form-data"> <input type ="file" name ="photo" accept="image/*"> <button type="submit" name="upload">+</button> </form> 
</div>
<form method="POST" action="parameters.php">
<label>Nom du profil</label> <input type="text" name="nom_profil" placeholder="Ajouter ou modifier votre nom"
value="<?php echo htmlspecialchars($nomActuel); ?>">
<button type="submit">Enregistrer</button>
</form>
</div>

<style>
.profil-container {
	display: flex;
	justify-content: center;
	margin: 20px;
}
.bouton-profil {
	width: 90px;
	height: 90px;
	border-radius: 50%;
	border: 2px solid #1877f2;
	background: #e5e5e5;
	display: flex;
	justify-content: center;
	align-items: center;
	cursor: pointer 
}
.bouton-profil span {
	fond-size: 40px;
	color: #1877f2;
}
	
.profil {
text-align:center;
padding: 20px;
}
.rond-profil{
width:110px;
height:110px;
border-radius:50%;
background: #ddd;
margin: 0 auto 20px;
display:flex;
align-items: center;
justify-content:center;
font-size:35px;
}
.profil input{
width:90%;
padding:12px;
border:1px solid #ccc;
border-radius:5px;
}
.profil button{
padding: 10px 20px;
margin-top: 12px;
}
</style>
<a href="Politique de confidentialite.html">Politique de confidentialité</a>
<p>Vapvap 2026</p>
<p> Version 1.0.0</p>
<a href="Deconnexion.php" class="btn-deconnexion">Deconnexion</a>
