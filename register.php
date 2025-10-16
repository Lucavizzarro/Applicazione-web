<?php
session_start();

function load_users() {
    $file = 'users.json';
    if (!file_exists($file)) return [];
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    return $data ?: [];
}

function save_users($users) {
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cf = strtoupper(trim($_POST['codice_fiscale'] ?? ''));
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $data_nascita = $_POST['data_nascita'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['conferma_password'] ?? '';

    if (!$cf || !$nome || !$cognome || !$data_nascita || !$password) {
        $error = "Compila tutti i campi.";
    } elseif ($password !== $confirm_password) {
        $error = "Le password non corrispondono.";
    } else {
        $users = load_users();
        if (isset($users[$cf])) {
            $error = "Utente già registrato.";
        } else {
            $users[$cf] = [
                'nome' => $nome,
                'cognome' => $cognome,
                'data_nascita' => $data_nascita,
                'password' => $password
            ];
            save_users($users);
            $success = "Registrazione avvenuta con successo. Puoi fare il login.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8" />
<title>Registrazione</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 400px; margin: auto; padding: 20px; }
  input, button { width: 100%; margin: 8px 0; padding: 8px; }
  .error { color: red; }
  .success { color: green; }
</style>
</head>
<body>

<h2>Registrazione</h2>

<?php if ($error): ?>
  <p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($success): ?>
  <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="post" action="register.php">
    Codice Fiscale:<br>
    <input type="text" name="codice_fiscale" required value="<?= htmlspecialchars($_POST['codice_fiscale'] ?? '') ?>"><br>

    Nome:<br>
    <input type="text" name="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"><br>

    Cognome:<br>
    <input type="text" name="cognome" required value="<?= htmlspecialchars($_POST['cognome'] ?? '') ?>"><br>

    Data di nascita:<br>
    <input type="date" name="data_nascita" required value="<?= htmlspecialchars($_POST['data_nascita'] ?? '') ?>"><br>

    Password:<br>
    <input type="password" name="password" required><br>

    Conferma Password:<br>
    <input type="password" name="conferma_password" required><br>

    <button type="submit">Registrati</button>
</form>

<p>Hai già un account? <a href="login.php">Accedi</a></p>

</body>
</html>
