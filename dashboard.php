<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

function load_users() {
    $file = 'users.json';
    if (!file_exists($file)) return [];
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    return $data ?: [];
}

$cf = $_SESSION['user'];
$users = load_users();

if (!isset($users[$cf])) {
    // utente non più presente: logout forzato
    session_destroy();
    header('Location: login.php');
    exit;
}

$user = $users[$cf];
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8" />
<title>Dashboard</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; }
</style>
</head>
<body>

<h2>Benvenuto <?= htmlspecialchars($user['nome']) ?> <?= htmlspecialchars($user['cognome']) ?></h2>

<p><strong>Codice Fiscale:</strong> <?= htmlspecialchars($cf) ?></p>
<p><strong>Data di nascita:</strong> <?= htmlspecialchars($user['data_nascita']) ?></p>

<p><a href="users.php">Visualizza tutti gli utenti</a></p>
<p><a href="logout.php">Logout</a></p>

</body>
</html>
