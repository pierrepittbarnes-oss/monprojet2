<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['email'])) {
    die("Utilisateur non connecté.");
}

$fichier = __DIR__ . '/profil.json';

// Lire les profils existants
if (file_exists($fichier)) {
    $profils = json_decode(file_get_contents($fichier), true);
} else {
    $profils = [];
}

if (!is_array($profils)) {
    $profils = [];
}

$email = $_SESSION['email'];

// Enregistrer le nom si le formulaire envoie aussi vers profil.php
if (isset($_POST['nom_profil'])) {
    $profils[$email]['nom_profil'] = trim($_POST['nom_profil']);
}

// Enregistrer la photo
if (isset($_FILES['photo']) &&
    $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

    $extension = strtolower(
        pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
    );

    if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {

        $dossier = __DIR__ . '/photos/';

        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $nomPhoto = uniqid('photo_') . '.' . $extension;

        if (move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            $dossier . $nomPhoto
        )) {
            $profils[$email]['photo'] = 'photos/' . $nomPhoto;
        }
    }
}

// Enregistrer dans profil.json
file_put_contents(
    $fichier,
    json_encode($profils, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

header('Location: parameters.php');
exit;
?>
