<?php

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et valider les données
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    }

    // Valider le prénom
    if (empty($username) || strlen($username) > 100) {
        die("Username invalide. Veuillez réessayer.");
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/static/img/darwin.png" type="image/x-icon">
    <title>Inscription réussie</title>
    <link rel="stylesheet" href="/static/css/style.css">
</head>

<body>
    <header class="header">
        <a href="/">
            <img src="/static/img/darwin.png" alt="Darwin the Prospector">
            <h3>PHrosPector | User built !</h3>
        </a>
    </header>
    <main class="main-content congrat-main" style="flex-direction:column;">
        <?php echo("
        <h3>username</h3>
        <p>$username</p>
        <h3>password</h3>
        <p>$hash</p><br>
        <p>Enrez ces informations dans la base de donnée manuellement pour des raisons de sécurité.</p>
        ");?>
    </main>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 PHrosPector. &#8226; Tous droits réservés.</p>
        </div>
    </footer>
</body>

</html>