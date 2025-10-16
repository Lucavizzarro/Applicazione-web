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

$users = load_users();
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8" />
<title>Lista Utenti</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 800px; margin: auto; padding: 20px; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #ddd; padding: 8px; }
  th { background-color: #f2f2f2; }
  a { text-decoration: none; color: blue; }
</style>
</head>
<body>

<h2>Utenti Registrati</h2>

<table>
    <thead>
        <tr>
            <th>Codice Fiscale</th>
            <th>Nome</th>
            <th>Cognome</th>
            <th>Data di Nascita</th>
            <th>Azioni</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $cf => $user): ?>
        <tr>
            <td><?= htmlspecialchars($cf) ?></td>
            <td><?= htmlspecialchars($user['nome']) ?></td>
            <td><?= htmlspecialchars($user['cognome']) ?></td>
            <td><?= htmlspecialchars($user['data_nascita']) ?></td>
            <td><a href="edit_user.php?cf=<?= urlencode($cf) ?>">Modifica</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><a href="dashboard.php">Torna alla Dashboard</a></p>

</body>
</html>
