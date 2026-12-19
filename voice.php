<?php
session_start();

/*
 * VAPVAP - voice.php
 * Comptes lus depuis utilisateurs.json.
 * Les vocaux sont enregistrés dans voice.json et dans le dossier voices/.
 */

$usersFile = __DIR__ . '/utilisateurs.json';
$voiceFile = __DIR__ . '/voice.json';
$voiceDir  = __DIR__ . '/voices';

if (!isset($_SESSION['email']) || $_SESSION['email'] === '') {
    http_response_code(401);
    exit('Veuillez vous connecter pour envoyer un vocal.');
}

$currentEmail = strtolower(trim($_SESSION['email']));

if (!is_dir($voiceDir)) {
    mkdir($voiceDir, 0755, true);
}

function readJsonFile($path, $default = []) {
    if (!file_exists($path)) {
        return $default;
    }
    $content = file_get_contents($path);
    $data = json_decode($content, true);
    return is_array($data) ? $data : $default;
}

function findUserEmail($user) {
    if (!is_array($user)) return '';
    return strtolower(trim((string)($user['email'] ?? '')));
}

$usersData = readJsonFile($usersFile, []);
$users = [];

/* Accepte utilisateur.json sous forme de liste ou de tableau indexé par email. */
foreach ($usersData as $key => $user) {
    if (!is_array($user)) continue;
    $email = findUserEmail($user);
    if ($email === '' && is_string($key) && strpos($key, '@') !== false) {
        $email = strtolower(trim($key));
    }
    if ($email !== '') {
        $users[$email] = $user;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_voice') {
    header('Content-Type: application/json; charset=utf-8');

    $recipient = strtolower(trim((string)($_POST['destinataire'] ?? '')));

    if ($recipient === '' || !isset($users[$recipient])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Choisissez un destinataire valide.']);
        exit;
    }
    if ($recipient === $currentEmail) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Vous ne pouvez pas vous envoyer un vocal à vous-même.']);
        exit;
    }
    if (!isset($_FILES['voice']) || $_FILES['voice']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Aucun enregistrement reçu.']);
        exit;
    }

    $audio = $_FILES['voice'];
    if ($audio['size'] > 15 * 1024 * 1024) {
        http_response_code(413);
        echo json_encode(['success' => false, 'message' => 'Le vocal dépasse la limite de 15 Mo.']);
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($audio['tmp_name']);
    file_put_contents(__DIR__ . '/mime_test.txt' $mime);
        
    $allowed = [
        
        'audio/webm' => 'webm',
        'audio/ogg'  => 'ogg',
        'application/ogg' => 'ogg',
        'audio/mp4'  => 'm4a',
        'audio/mpeg' => 'mp3',
        'audio/wav'  => 'wav',
        'audio/x-wav'=> 'wav',
        'audio/3gpp' => '3gp',
        'audio/aac' => 'aac',
        'audio/amr' => 'amr',
        'audio/amr-wb' => 'awb',
        'audio/3gpp2' => '3g2',
        'audio/x-m4a' => 'm4a',
        'audio/x-aac' => 'acc',
        'audio/x-caf' => 'caf',
        'audio/x-ms-wma' => 'wma',
        'audio/x-pn-wav' => 'wav'
    ];

    if (!isset($allowed[$mime])) {
        http_response_code(415);
        echo json_encode(['success' => false, 'message' => 'Format audio non accepté par le serveur.']);
        exit;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $destination = $voiceDir . '/' . $filename;

    if (!move_uploaded_file($audio['tmp_name'], $destination)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Impossible d’enregistrer le fichier vocal.']);
        exit;
    }

    $voices = readJsonFile($voiceFile, []);
    $voices[] = [
        'expediteur' => $currentEmail,
        'destinataire' => $recipient,
        'fichier' => 'voices/' . $filename,
        'date' => date('Y-m-d'),
        'heure' => date('H:i:s'),
        'type' => 'voice'
    ];

    $saved = file_put_contents(
        $voiceFile,
        json_encode($voices, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        LOCK_EX
    );

    if ($saved === false) {
        @unlink($destination);
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erreur pendant la sauvegarde dans voice.json.']);
        exit;
    }

    echo json_encode(['success' => true, 'message' => 'Vocal envoyé avec succès.']);
    exit;
}

function displayUserName($user, $email) {
    $first = trim((string)($user['username'] ?? $user['prenom'] ?? ''));
    $last  = trim((string)($user['last_name'] ?? $user['nom'] ?? ''));
    $name = trim($first . ' ' . $last);
    return $name !== '' ? $name : $email;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>VAPVAP - Voice</title>
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        padding: 22px 14px;
        background: #eaf4ff;
        color: #17324d;
        font-family: Arial, sans-serif;
    }
    .voice-box {
        max-width: 430px;
        margin: 25px auto;
        padding: 22px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(20, 70, 120, .10);
    }
    h2 { margin: 0 0 20px; text-align: center; color: #1877d2; }
    label { display: block; margin: 14px 0 7px; font-weight: bold; }
    select {
        width: 100%;
        padding: 12px;
        border: 1px solid #bdd8f2;
        border-radius: 10px;
        background: white;
        font-size: 16px;
    }
    .controls { display: flex; gap: 10px; margin-top: 20px; }
    button {
        flex: 1;
        border: 0;
        border-radius: 11px;
        padding: 13px 10px;
        color: white;
        background: #1877d2;
        font-size: 15px;
        font-weight: bold;
    }
    button:disabled { opacity: .45; }
    #stopBtn { background: #d94848; }
    #sendBtn { width: 100%; margin-top: 12px; background: #1264b0; }
    #status { min-height: 22px; margin-top: 16px; text-align: center; font-size: 14px; }
    audio { width: 100%; margin-top: 14px; }
</style>
</head>
<body>
<div class="voice-box">
    <h2>VAPVAP Voice</h2>

    <form id="voiceForm">
        <label for="destinataire">Choisir le destinataire</label>
        <select id="destinataire" name="destinataire" required>
            <option value="">-- Sélectionner un utilisateur --</option>
            <?php foreach ($users as $email => $user): ?>
                <?php if ($email !== $currentEmail): ?>
                    <option value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars(displayUserName($user, $email), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>

        <div class="controls">
            <button type="button" id="recordBtn">Enregistrer</button>
            <button type="button" id="stopBtn" disabled>Arrêter</button>
        </div>

        <audio id="preview" controls hidden></audio>
        <button type="button" id="sendBtn" disabled>Envoyer le vocal</button>
        <div id="status" role="status"></div>
    </form>
</div>

<script>
const recordBtn = document.getElementById('recordBtn');
const stopBtn = document.getElementById('stopBtn');
const sendBtn = document.getElementById('sendBtn');
const preview = document.getElementById('preview');
const statusBox = document.getElementById('status');
const recipient = document.getElementById('destinataire');

let recorder = null;
let audioChunks = [];
let audioBlob = null;

recordBtn.addEventListener('click', async () => {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !window.MediaRecorder) {
        statusBox.textContent = 'Votre navigateur ne prend pas en charge l’enregistrement vocal.';
        return;
    }
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        audioChunks = [];
        recorder = new MediaRecorder(stream);
        recorder.addEventListener('dataavailable', event => {
            if (event.data && event.data.size > 0) audioChunks.push(event.data);
        });
        recorder.addEventListener('stop', () => {
            audioBlob = new Blob(audioChunks, { type: recorder.mimeType || 'audio/webm' });
            preview.src = URL.createObjectURL(audioBlob);
            preview.hidden = false;
            sendBtn.disabled = false;
            stream.getTracks().forEach(track => track.stop());
            statusBox.textContent = 'Enregistrement terminé. Écoutez avant l’envoi.';
        });
        recorder.start();
        recordBtn.disabled = true;
        stopBtn.disabled = false;
        sendBtn.disabled = true;
        statusBox.textContent = 'Enregistrement en cours…';
    } catch (error) {
        statusBox.textContent = 'Accès au microphone refusé ou indisponible.';
    }
});

stopBtn.addEventListener('click', () => {
    if (recorder && recorder.state === 'recording') {
        recorder.stop();
        recordBtn.disabled = false;
        stopBtn.disabled = true;
    }
});

sendBtn.addEventListener('click', async () => {
    if (!audioBlob) return;
    if (!recipient.value) {
        statusBox.textContent = 'Choisissez d’abord un destinataire.';
        return;
    }

    const formData = new FormData();
    formData.append('action', 'send_voice');
    formData.append('destinataire', recipient.value);

    let extension = 'webm';
    if (audioBlob.type.includes('ogg')) extension = 'ogg';
    else if (audioBlob.type.includes('mp4')) extension = 'm4a';
    formData.append('voice', audioBlob, 'vocal.' + extension);

    sendBtn.disabled = true;
    statusBox.textContent = 'Envoi en cours…';

    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        const result = await response.json();
        statusBox.textContent = result.message || 'Réponse du serveur reçue.';
        if (result.success) {
            audioBlob = null;
            preview.hidden = true;
            preview.removeAttribute('src');
        } else {
            sendBtn.disabled = false;
        }
    } catch (error) {
        statusBox.textContent = 'Erreur de connexion pendant l’envoi.';
        sendBtn.disabled = false;
    }
});
</script>
</body>
</html>
