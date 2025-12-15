<?php
session_start();

include "connect_db.php";

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: get_phros.php");
    exit;
}

// Vérifier les informations de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $user = $stmt->bind_param("s", $username);
    $user = $stmt->execute();
    $user = $stmt->store_result();
    

    if ($stmt->num_rows == 0) {
        $error = "Informations incorrects !";
        exit;
    }

    $stmt->bind_result($id, $hash);
    $stmt->fetch();

    if (password_verify($password, $hash)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: get_phros.php");
        exit;
    } else {
        $error = "Informations incorrects !";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="shortcut icon" href="/static/img/darwin.png" type="image/x-icon">
    <link rel="stylesheet" href="/static/css/style.css">
    <style>
        body { 
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            text-align: center;
        }

        main {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <header class="header">
    <a href="/">    
        <img src="/static/img/darwin.png" alt="Darwin the Prospector">
        <h3>PHrosPector | Admin login</h3>
    </a>
    </header>
    <main>
        <h1>Connexion</h1>
        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" name="username" id="username" required>
            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>
            <button type="submit">Se connecter</button>
        </form>
    </main>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 PHrosPector. &#8226; Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
