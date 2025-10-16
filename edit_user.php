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
    return $data ? $data : [];
}

function save_users($users) {
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
}

$error = '';
$success = '';

$cf = $_GET['cf'] ?? '';
$cf = strtoupper(trim($cf));
$users = load_users();

if (!$cf || !isset($users[$cf])) {
    die('Utente non trovato.');
}

$user = $users[$cf];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $data_nascita = $_POST['data_nascita'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['conferma_password'] ?? '';

    if (!$nome || !$cognome || !$data_nascita) {
        $error = "Compila tutti i campi obbligatori.";
    } elseif ($password !== $confirm_password) {
        $error = "Le password non corrispondono.";
    } else {
        $users[$cf]['nome'] = $nome;
        $users[$cf]['cognome'] = $cognome;
        $users[$cf]['data_nascita'] = $data_nascita;

        // Cambia password solo se non vuota
        if ($password !== '') {
            $users[$cf]['password'] = $password;
        }

        save_users($users);
        $success = "Dati aggiornati con successo.";
        $user = $users[$cf]; // aggiorna dati per mostrare valori aggiornati
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8" />
<title>Modifica Utente</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 400px; margin: auto; padding: 20px; }
  input, button { width: 100%; margin: 8px 0; padding: 8px; }
  .error { color: red; }
  .success { color: green; }
</style>
</head>
<body>

<h2>Modifica Utente: <?= htmlspecialchars($cf) ?></h2>

<?php if ($error): ?>
  <p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($success): ?>
  <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="post" action="">
    Nome:<br>
    <input type="text" name="nome" required value="<?= htmlspecialchars($user['nome']) ?>"><br>

    Cognome:<br>
    <input type="text" name="cognome" required value="<?= htmlspecialchars($user['cognome']) ?>"><br>

    Data di nascita:<br>
    <input type="date" name="data_nascita" required value="<?= htmlspecialchars($user['data_nascita']) ?>"><br>

    Nuova Password (lascia vuoto per mantenere quella attuale):<br>
    <input type="password" name="password"><br>

    Conferma Nuova Password:<br>
    <input type="password" name="conferma_password"><br>

    <button type="submit">Aggiorna</button>
</form>

<p><a href="users.php">Torna alla lista utenti</a></p>

</body>
</html>
