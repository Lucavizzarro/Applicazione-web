<?php
session_start();

function load_users() {
    $file = 'users.json';
    if (!file_exists($file)) return [];
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    return $data ?: [];
}

$error = '';
$input_nome = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_nome = trim($_POST['nome'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$input_nome || !$password) {
        $error = "Inserisci nome e password.";
    } else {
        $users = load_users();
        $found = false;

        // Cerca utente per nome (case insensitive) e password
        foreach ($users as $cf => $user) {
            if (strcasecmp($user['nome'], $input_nome) === 0 && $user['password'] === $password) {
                $_SESSION['user'] = $cf; // salvo codice fiscale in sessione
                $found = true;
                break;
            }
        }

        if ($found) {
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "Credenziali non valide.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8" />
<title>Login</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 400px; margin: auto; padding: 20px; }
  input, button { width: 100%; margin: 8px 0; padding: 8px; }
  .error { color: red; }
</style>
</head>
<body>

<h2>Login</h2>

<?php if ($error): ?>
  <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="login.php">
    Nome:<br>
    <input type="text" name="nome" required value="<?= htmlspecialchars($input_nome) ?>"><br>

    Password:<br>
    <input type="password" name="password" required><br>

    <button type="submit">Accedi</button>
</form>

<p>Non hai un account? <a href="register.php">Registrati</a></p>

</body>
</html>
