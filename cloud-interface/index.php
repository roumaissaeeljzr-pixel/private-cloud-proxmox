<?php
session_start();
$config = require '/etc/cloud-db.php';
$storage = '/mnt/cloud-share/demo-web';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['demo_ids'] ??= [];
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$dbOnline = false;
$users = [];
$files = [];
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
$mounts = @file('/proc/self/mountinfo', FILE_IGNORE_NEW_LINES) ?: [];
$mounted = false;
foreach ($mounts as $line) {
    if (preg_match('~^\S+ \S+ \S+ \S+ /mnt/cloud-share .* - cifs //192\.168\.237\.13/Commun(?: |$)~i', $line)) { $mounted = true; break; }
}
$storageOnline = $mounted && is_dir($storage) && is_writable($storage);
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
    $conn->real_connect($config['host'], $config['user'], $config['password'], $config['database']);
    $conn->set_charset('utf8mb4');
    $dbOnline = true;
} catch (Throwable $ex) { $message = 'Connexion MySQL indisponible.'; }
if (isset($_GET['download'])) {
    $name = basename((string)$_GET['download']);
    $path = $storage . '/' . $name;
    if (!$storageOnline || !is_file($path) || is_link($path)) { http_response_code(404); exit; }
    header('Content-Type: application/octet-stream');
    header('X-Content-Type-Options: nosniff');
    header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode($name));
    header('Content-Length: ' . filesize($path));
    readfile($path); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) throw new Exception('Requête invalide.');
        $action = $_POST['action'] ?? '';
        if ($action === 'add' && $dbOnline) {
            $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
            if (!$name || strlen($name) > 100 || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception('Nom ou email invalide.');
            $stmt = $conn->prepare('INSERT INTO users (name, email) VALUES (?, ?)');
            $stmt->bind_param('ss', $name, $email); $stmt->execute();
            $_SESSION['demo_ids'][] = (int)$conn->insert_id;
            $_SESSION['message'] = 'Utilisateur ajouté dans MySQL.';
        } elseif ($action === 'delete' && $dbOnline) {
            $id = (int)($_POST['id'] ?? 0);
            if (!in_array($id, $_SESSION['demo_ids'], true)) throw new Exception('Seuls les utilisateurs ajoutés dans cette session peuvent être supprimés.');
            $stmt = $conn->prepare('DELETE FROM users WHERE id = ?'); $stmt->bind_param('i', $id); $stmt->execute();
            $_SESSION['demo_ids'] = array_values(array_diff($_SESSION['demo_ids'], [$id]));
            $_SESSION['message'] = 'Utilisateur supprimé.';
        } elseif ($action === 'upload' && $storageOnline) {
            $file = $_FILES['file'] ?? null;
            if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) throw new Exception('Fichier invalide ou trop volumineux.');
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['txt','pdf','png','jpg'], true)) throw new Exception('Format non autorisé.');
            $name = bin2hex(random_bytes(4)) . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
            if (!move_uploaded_file($file['tmp_name'], $storage . '/' . $name)) throw new Exception('Échec du stockage.');
            $_SESSION['message'] = 'Fichier enregistré sur Samba.';
        } else { throw new Exception('Service indisponible ou action inconnue.'); }
        header('Location: index.php'); exit;
    } catch (Throwable $ex) { $message = 'Opération impossible. Vérifiez les services et les données.'; }
}
if ($dbOnline) {
    try { $users = $conn->query('SELECT id, name, email FROM users ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC); }
    catch (Throwable $ex) { $message = 'Lecture de la table users impossible.'; }
}
if ($storageOnline) foreach (scandir($storage) ?: [] as $name) if (is_file($storage . '/' . $name) && !is_link($storage . '/' . $name)) $files[] = $name;
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ENIAD Private Cloud</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#1e293b;font-family:Arial,sans-serif}header{background:#0f172a;color:white;padding:30px 7%}header h1{margin:0 0 8px}header p{margin:0;color:#94a3b8}main{max-width:1200px;margin:auto;padding:30px}.services{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:25px}.card{background:white;padding:24px;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 3px 12px #00000008}.card h2,.card h3{margin-top:0}.online{color:#15803d;font-weight:bold}.offline{color:#dc2626;font-weight:bold}.layout{display:grid;grid-template-columns:1.5fr 1fr;gap:20px}label{display:block;margin-top:12px}input{width:100%;padding:12px;margin:8px 0 15px;border:1px solid #cbd5e1;border-radius:7px}button,.download{background:#2563eb;color:white;padding:11px 16px;border:0;border-radius:7px;cursor:pointer;text-decoration:none}button:disabled{opacity:.5;cursor:not-allowed}.delete{background:#dc2626;padding:7px 10px}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{padding:11px 6px;text-align:left;border-bottom:1px solid #e2e8f0;overflow-wrap:anywhere}th{background:#f8fafc}.file{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 0;border-bottom:1px solid #e2e8f0;overflow-wrap:anywhere}.message{padding:15px;background:#dbeafe;border-radius:8px;margin-bottom:20px}small{color:#64748b}footer{text-align:center;color:#64748b;padding:30px}@media(max-width:800px){.services,.layout{grid-template-columns:1fr}}
</style></head><body>
<header><h1>ENIAD Private Cloud</h1><p>Infrastructure virtualisée | Proxmox VE</p></header>
<main><div class="services">
<div class="card"><h3>Serveur Web</h3><p>192.168.237.11</p><p>Apache + PHP — Port 80</p><span class="online">● En ligne</span></div>
<div class="card"><h3>Base de données</h3><p>192.168.237.12</p><p>MySQL — Port 3306</p><span class="<?= $dbOnline?'online':'offline' ?>"><?= $dbOnline?'● Connecté':'● Indisponible' ?></span></div>
<div class="card"><h3>Stockage Cloud</h3><p>192.168.237.13</p><p>Samba — Port 445</p><span class="<?= $storageOnline?'online':'offline' ?>"><?= $storageOnline?'● Partage monté':'● Indisponible' ?></span></div></div>
<?php if ($message): ?><div class="message"><?= e($message) ?></div><?php endif; ?>
<div class="layout"><section class="card"><h2>Gestion des utilisateurs</h2><small>Données enregistrées sur VM-Database</small>
<form method="POST"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="add"><label for="name">Nom complet</label><input id="name" name="name" maxlength="100" required placeholder="Étudiant de démonstration"><label for="email">Adresse email</label><input id="email" name="email" type="email" maxlength="255" required placeholder="demo@example.com"><button <?= !$dbOnline?'disabled':'' ?>>Ajouter un utilisateur</button></form>
<h3 style="margin-top:30px">Utilisateurs (<?= count($users) ?>)</h3><table><tr><th>ID</th><th>Nom</th><th>Email</th><th>Action</th></tr>
<?php foreach ($users as $user): ?><tr><td><?= e($user['id']) ?></td><td><?= e($user['name']) ?></td><td><?= e($user['email']) ?></td><td><?php if(in_array((int)$user['id'],$_SESSION['demo_ids'],true)): ?><form method="POST" onsubmit="return confirm('Supprimer cet utilisateur de démonstration ?')"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($user['id']) ?>"><button class="delete">Supprimer</button></form><?php else: ?><small>Existant</small><?php endif; ?></td></tr><?php endforeach; ?></table></section>
<section class="card"><h2>Stockage de fichiers</h2><small>Fichiers enregistrés sur VM-Storage</small><form method="POST" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="upload"><input type="file" name="file" accept=".txt,.pdf,.png,.jpg" required><button <?= !$storageOnline?'disabled':'' ?>>Importer dans le cloud</button></form><p><small>Formats : TXT, PDF, PNG, JPG — 2 Mio maximum.</small></p><h3>Fichiers stockés (<?= count($files) ?>)</h3><?php foreach ($files as $file): ?><div class="file"><span><?= e($file) ?></span><a class="download" href="?download=<?= urlencode($file) ?>">Télécharger</a></div><?php endforeach; ?></section></div></main><footer>ENIAD — Mini-projet Cloud Computing 2026–2027<p>DABA Siham | El Jazzar Noussaiba | El Garai Khalil</p></footer></body></html>
