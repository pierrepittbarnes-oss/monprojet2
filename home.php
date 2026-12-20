<?php
session_start();
$profils = [];
if (files_exits("profil.json")) {
    $profils = json_decode(file_get_contents("profil.json"), true) ?? [];
}
$email = $_SESSION['email'] ?? '';
$profil = $profil[$email] ?? [];

$nom = $profil['nom_profil'] ?? '';
$photo = $profil['photo'] ?? '';
?>


echo $_SESSION["email"] ?? "EMAIL ABSENT";
var_dump($_SESSION);
$recherche = trim($_GET['recherche'] ?? '');
$profils = json_decode(file_get_contents("profil.json"), true) ?? [];
$resultats = [];
if (!is_array($profils)) {
	$profils = [];
}
foreach ($profils as $email => $profil) {
	
	
if (stripos($profil['nom_profil'] ?? '', $recherche) !== false && $recherche !== '') {
		$resultats[$email] = $profil;
		echo htmlspecialchars($profil['nom_profil']);
	}
}
foreach ($profils as $email => $profil) { 
$email = $_SESSION["email"] ?? "";
$nomProfil = $profils[$email]["nom_profil"] ?? "";

$fichier = "utilisateurs.json";
$utilisateurs = json_decode(file_get_contents($fichier), true) ?? [];
$email = $_SESSION["email"] ?? "";
$nomActuel = "";
}
foreach ($utilisateurs as $u) {
	if (($u["email"] ?? "") == $email) {
		$nomActuel = $u["nom_profil"] ?? $u["nom_utilisateurs"] ?? "";
	break;
}
}

$email = $_SESSION['email'] ?? '';
$fichier = "Messages.json";
$messages = [];
if (is_file($fichier) && is_readable($fichier)) {
	$messages = json_decode(file_get_contents($fichier), true) ?? [];
}
$conversations = [];

foreach ($messages as $message) {
	 
	 $expediteur = $message['expediteur'] ?? '';
	 $destinataire = $message['destinataire'] ?? '';
	 $texte = $message['message'] ?? '';
	 
	 if ($expediteur == $email) {
	   $contact = trim($destinataire);
		 
	 }
	 elseif ($destinataire == $email) {
		 $contact = $expediteur;
	 }
    else {
    continue;
    }
   $conversations[$contact] = $texte;	
 }
	 
	 
?>

<!Doctype html>
<a href="https://monprojet22.onrender.com/?email=<?= urlencode($_SESSION['email']) ?>">Messagerie</a>
📩
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><Vapvap></title>
	
<style>
body {
	margin:0;
	font-family:Arial, sans-serif;
	background:#f0f2f5;
}

.navbar {
	background: #0879c9;
	color:white;
	paddind:18px;
	text-align:center;
	font-size:24px;
	font-weight:bold;
}
.recherche {
	display:flex;
	align-items:center;
	gap:12px;
}

.recherche input{
	width:300px;
	flex:none;
	padding:13px;
	border:none;
	border-radius:20px;
	font-size:15px;
}
.parametres{
	font-size:28px;
	cursor:pointer;
}
.encadrements{
	display:flex;
	gap:10px;
	padding;10px;
}
.encadrements{
	flex:1;
	background:red;
	border-radius:12px;
	paddind:20px 5px;
	text-align:center;
	border:1px solid #ddd;
}
.photo{
	width:55px;
	height:55px;
	border-radius:50%;
	background:#ddd;
	margin:auto;
}
.conversations {
	background:grenn;
	margin:10px;
	paddind:15px;
	border-radius:12px;
}
.conversations{
	paddind:15PX;
	border-bottom:1px solid #ddd;
}
.menu-points{
	font-size:30px;
	font-weight:bold;
	color: #000;
	margin-right:10px;
	text-decoration:none;
	position: absolute;
	top: 70px;
	right: 20px;
}
@media (max-width: 600px) {
	.menu-points {
		top: 80px;
	}
}
.nom-profil{
	text-align: center;
	font-weight: bold;
	font-size:16px;
	color:black;
	margin-top:8px;
}
.conteneur-messages {
	width: 100%;
	min-height:400px;
	background: white;
	padding: 10px;
	border-radius:8px;
}
.message {
background: #4A90E2;
color:white;
padding:10px;
margin:8px;
border-radius:12px;
max-width:70%;
width:fit-content;
overflow-wrap:break-word;
}

.moi{
background:#d9fdd3;
mrgin-left:auto;
text-align:right;
}
.autre{
background: #ffffff;
margin-right:auto;
text-align:left;
}
.boutton-message{
	display: inline-block;
	background: #1877f2;
	color:white;
	text-decoration:none;
	border-radius:25px;
	padding: 8px 15px;
	font-size:13px;
	margin-left:700px;
}
.navigation {
	display: flex;
	justify-content: space-around;
	aligns-item: center;
	gap: 12px;
	padding: 10px;
	background: #ffffff;
	position: fixed;
	bottom: 0;
	left: 0;
	width: 100%;
    box-sizing: border-box;
	z-index: 1000;
}
.navigation a {
	display: flex;
	flex-direction: column;
	justify-content: center;
	align-items: center;
	width: 60px;
	height: 42px;
	background: #e8f2ff;
	border: 1px solid #b8d5ff;
	border-radius: 10px;
	color: #1877f2;
	text-decoration: none;
	font-size: 13px;
	gap: 5px;
}
.navigation i {
	width: 23px;
	height: 23px;
}
	
	
	
	
	
</style>
</head>
<body>

<div class="navbar">
Vapvap
</div>
<form method="GET" action="home.php">
<div class="recherche">
<input type="text" name="recherche" placeholder="Rechercher une conversation"> <div id="resultats"></div>
 <?php foreach ($resultats as $email => $profil): ?>
 <p><?= htmlspecialchars($profil['nom_profil'] ?? '') ?></p> <?php endforeach; ?> </div></form><a href="parameters.php" class="menu-points">⁝</a></div>
</div>
<div class="encadrements">

<div class="encadrement">
<div class="photo"></div>

<div class="profil">
	<?php if (!empty($photo)): ?>
	    <img src="<?= htmlspecialchars($photo) ?>" class="photo-profil">
	<?php endif; ?>

	<span><?= htmlspecialchars($nom) ?></span> 
</div>
<div class="nom-profil"> ?>
	
<?php echo "  "  . htmlspecialchars($nomProfil); ?>
</div>

</div>

</div>

<div class="conversations">
<h3>LISTE DES CONVERSATIONS</h3>
<div class="conteneur-messages"> <div>
<?php
$fichier = "Messages.json";
if (file_exists($fichier)) {
	$messages = json_decode(file_get_contents($fichier), true);
	if (is_array($messages)) {
     	foreach ($messages as $m) {
		if ($m["expediteur"] == $_SESSION["email"]) {
		echo "<div class='message'>";
		echo '<div style="background:blue;color:white;padding:10px;margin:5px;text-align:right;">';
		} else {
		    echo '<div style="background:green;color:white;padding:10px;margin:5px;text-align:right;">';
		}
		echo '<div style="font-size:13px;">' . htmlspecialchars($m["expediteur"]) . '</div>';
		echo '<div style="font-size:12px;">' . htmlspecialchars($m["date"] ?? "") . '</div>';
		echo htmlspecialchars($m["message"]);
		echo '</div>';
	 }
   }
}
?>
</div>
<?php foreach ($conversations as $contact => $dernierMessage): ?>
<div class="conversation">
   <strong><?php echo htmlspecialchars($contact); ?></strong>
   </div>
   <?php endforeach; ?>
<!doctype html>
	<html lang="fr">
<img src="vapvap_home.jpg" alt="vapvap" width="80%">
		<nav class="navigation">
			<a href="home.php"> 
				<i data-lucide="house"></i>
				<span>home</span>
			</a>

			<a href="Reels1.php">
				<i data-lucide="clapperboard"></i>
				<span>reels</span>
				</a>
			
			<a href="voice.php">
				<i data-lucide="mic"></i>
				<span>voice</span>
			</a>
			
		</nav>

</div>
</body>
</html>
