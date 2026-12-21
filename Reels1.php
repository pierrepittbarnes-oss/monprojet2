<?php
session_start();

$usersFile = __DIR__ . '/utilisateurs.json';
$reelsFile = __DIR__ . '/reels.json';

// Vérifier la connexion
if (!isset($_SESSION['email'])) {
    die("Veuillez vous connecter.");
}

$expediteur = $_SESSION['email'];

// Lire les utilisateurs
$utilisateurs = file_exists($usersFile)
    ? json_decode(file_get_contents($usersFile), true)
    : [];

if (!is_array($utilisateurs)) {
    $utilisateurs = [];
}

// Initialiser reels.json
if (!file_exists($reelsFile)) {
    file_put_contents($reelsFile, '[]');
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destinataire = $_POST['destinataire'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (!isset($_FILES['video']) ||
        $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $message = "Veuillez choisir une vidéo.";
    } elseif (!isset($utilisateurs[$destinataire]) ||
              $destinataire === $expediteur) {
        $message = "Destinataire invalide.";
    } else {
        $extension = strtolower(pathinfo(
            $_FILES['video']['name'], PATHINFO_EXTENSION
        ));

        $extensionsAutorisees = ['mp4', 'webm', 'mov'];

        if (!in_array($extension, $extensionsAutorisees, true)) {
            $message = "Format vidéo non autorisé.";
        } else {
            $dossier = __DIR__ . '/videos/';

            if (!is_dir($dossier)) {
                mkdir($dossier, 0755, true);
            }

            $nomVideo = uniqid('reel_', true) . '.' . $extension;

            if (move_uploaded_file(
                $_FILES['video']['tmp_name'],
                $dossier . $nomVideo
            )) {
                $reels = json_decode(
                    file_get_contents($reelsFile), true
                );

                if (!is_array($reels)) {
                    $reels = [];
                }

                $reels[] = [
                    'expediteur' => $expediteur,
                    'destinataire' => $destinataire,
                    'video' => 'videos/' . $nomVideo,
                    'description' => $description,
                    'date' => date('Y-m-d'),
                    'heure' => date('H:i:s')
                ];

                file_put_contents(
                    $reelsFile,
                    json_encode(
                        $reels,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                    ),
                    LOCK_EX
                );

                $message = "Reel envoyé avec succès !";
            } else {
                $message = "Erreur pendant l'envoi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>VAPVAP - Reels</title>
</head>
<body>

<h2>vapvap Reels</h2>

<p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>

<form method="POST" enctype="multipart/form-data">
    <label>Choisir le destinataire</label>

    <select name="destinataire" required>
        <option value="">Sélectionner un utilisateur</option>
        <?php foreach ($utilisateurs as $utilisateur): ?>
           <?$email = $utilisateur['email']; ?>
            
                <option value="<?php echo htmlspecialchars($email); ?>">
                    <?php echo htmlspecialchars($utilisateur['nom']); ?>
                </option>
        
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Choisir une vidéo</label>
    <input type="file" name="video"
           accept="video/mp4,video/webm,video/quicktime" required>

    <br><br>

    <label>Description</label>
    <textarea name="description"></textarea>

    <br><br>

    <button type="submit">Envoyer le Reel</button>
</form>
    <!doctype html>
    <div class="conteneur-reels">
    <h4><p> Les vidéos apparaîtront ici</p></h4>
    </div>
</body>
    <style>
.conteneur-reels {
    width: 100%;
    max-width: 450px;
    min-height: 599px;
    margin: 20px auto;
    padding: 10px;
    background: #111;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    overflow: hidden;
}
    
    
    </style>
</html>

