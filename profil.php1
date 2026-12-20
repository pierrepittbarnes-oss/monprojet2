<?php
session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    http_response_code(401);
    exit("Utilisateur non connecté");
}

$fichier = __DIR__ . "/profil.json";

// Créer profil.json s'il n'existe pas
if (!file_exists($fichier)) {
    file_put_contents($fichier, "{}", LOCK_EX);
}

// Lire les profils existants
$profils = json_decode(file_get_contents($fichier), true);
if (!is_array($profils)) {
    $profils = [];
}

$email = $_SESSION['email'];

// Enregistrer la photo envoyée
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        exit("Erreur lors de l'envoi de la photo.");
    }

    $type = mime_content_type($_FILES['photo']['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($extensions[$type])) {
        exit("Format accepté : JPG, PNG ou WEBP.");
    }

    if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
        exit("Photo trop volumineuse : maximum 5 Mo.");
    }

    $dossier = __DIR__ . "/photos/";
    if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
        exit("Impossible de créer le dossier photos.");
    }

    // Nom de fichier stable par utilisateur
    $nom = hash('sha256', strtolower($email)) . "." . $extensions[$type];

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . $nom)) {
        exit("Impossible d'enregistrer la photo.");
    }

    $profils[$email] = [
        'photo' => "photos/" . $nom
    ];

    $json = json_encode(
        $profils,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );

    if (file_put_contents($fichier, $json, LOCK_EX) === false) {
        exit("Impossible de mettre à jour profil.json.");
    }

    echo "Photo de profil enregistrée.";
    exit;
}

// Afficher la photo actuelle si elle existe
$photo = $profils[$email]['photo'] ?? '';

if ($photo !== '') {
    echo '<img src="' . htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') .
         '" alt="Photo de profil" width="120" height="120" ' .
         'style="object-fit:cover;border-radius:50%;">';
}
?>
<form action="profil.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
    <button type="submit">Enregistrer la photo</button>
</form>
