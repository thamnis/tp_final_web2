<?php
session_start();

// Vérifiez si l'utilisateur est connecté
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Se connecter à la base de données
include 'connect_db.php';

// Initialiser une variable pour les prospects
$subscribers = [];

// Vérifier si une action est demandée (ajouter, modifier, supprimer, exporter)
$username = $_SESSION['username'] ?? null;

$action = $_POST['action'] ?? $_GET['action'] ?? null;

// Exécuter les actions correspondantes
if ($action === 'add') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    if (!empty($name) && !empty($email)) {
        $stmt = $conn->prepare("INSERT INTO subscribers (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();
        $stmt->close();
    }
} elseif ($action === 'edit') {
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $email = $_POST['email'] ?? null;
    if ($id && ($name || $email)) {
        if ($name) {
            $stmt = $conn->prepare("UPDATE subscribers SET name = ? WHERE id = ?");
            $stmt->bind_param("si", $name, $id);
            $stmt->execute();
            $stmt->close();
        }
        if ($email) {
            $stmt = $conn->prepare("UPDATE subscribers SET email = ? WHERE id = ?");
            $stmt->bind_param("si", $email, $id);
            $stmt->execute();
            $stmt->close();
        }
    }
} elseif ($action === 'delete') {
    $id = $_POST['id'] ?? null;
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM subscribers WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
} elseif ($action === 'export_csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="subscribers.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Nom', 'Email', 'Date d\'inscription']);
    $result = $conn->query("SELECT id, name, email, DateRegistered FROM subscribers");
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// Récupérer les prospects depuis la base de données
$result = $conn->query("SELECT id, name, email, DateRegistered FROM subscribers");
if ($result) {
    $subscribers = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/static/img/darwin.png" type="image/x-icon">
    <title>Gestion des phrospects</title>
    <link rel="stylesheet" href="/static/css/style-get.css">
    <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
    <header class="header">
    <a href="/">    
        <img src="/static/img/darwin.png" alt="Darwin the Prospector">
        <h3>PHrosPector | Admin panel</h3>
    </a>
    </header>
    <main>
        <form action="logout.php" method="post" style="text-align: right; margin-bottom: 1rem; width: max-content;">
            <?php echo '<p style="text-transform: capitalize;">Admin '.$username.'</p>'; ?>
            <button type="submit">Déconnexion</button>
        </form>

        <h1>Gestion des prospects</h1>

        <!-- Formulaire pour ajouter un abonné -->
        <form action="get_phros.php" method="post" class="form-add">
            <legend>Ajouter un prospect</legend>
            <input type="hidden" name="action" value="add">
            <input type="text" name="name" placeholder="Nom" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit">Ajouter</button>
        </form>

        <!-- Tableau des prospects -->
        <table>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php if (!empty($subscribers)): ?>
                <?php foreach ($subscribers as $subscriber): ?>
                <tr>
                    <td><?= htmlspecialchars($subscriber['id']) ?></td>
                    <td>
                        <form action="get_phros.php" method="post" class="line">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($subscriber['id']) ?>">
                            <input type="text" name="name" value="<?= htmlspecialchars($subscriber['name']) ?>" class="edit-input">
                        </form>
                    </td>
                    <td>
                        <form action="get_phros.php" method="post" class="line">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($subscriber['id']) ?>">
                            <input type="email" name="email" value="<?= htmlspecialchars($subscriber['email']) ?>" class="edit-input">
                        </form>
                    </td>
                    <td>
                        <form action="get_phros.php" method="post" class="line" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($subscriber['id']) ?>">
                            <button type="submit" class="delete-btn">&times;</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Aucun abonné trouvé.</td>
                </tr>
            <?php endif; ?>
        </table>

        <!-- Bouton pour exporter en CSV -->
        <form action="get_phros.php" method="post" class="form-export line">
            <input type="hidden" name="action" value="export_csv">
            <button type="submit">Exporter en CSV</button>
        </form>
    </main>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 PHrosPector &#8226; Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
