<?php
// Inclure la connexion à la base de données
include 'connect_db.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et valider les données
    $prenom = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Valider le prénom
    if (empty($prenom) || strlen($prenom) > 100 || !preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $prenom)) {
        die("Prénom invalide. Veuillez réessayer.");
    }

    // Valider l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Adresse email invalide. Veuillez réessayer.");
    }

    // Préparer la requête d'insertion
    $stmt = $conn->prepare("INSERT INTO subscribers (name, email) VALUES (?, ?)");
    if ($stmt) {
        $stmt->bind_param("ss", $prenom, $email);

        // Exécuter et vérifier
        if ($stmt->execute()) {
            header("Location: /static/page/success.html"); // Redirection en cas de succès
            exit;
        } else {
            error_log("Erreur SQL : " . $stmt->error, 3, "/logs/errors.log");
            die("Erreur lors de l'inscription. Veuillez réessayer plus tard.");
        }
        $stmt->close();
    } else {
        error_log("Erreur de préparation SQL : " . $conn->error, 3, "/logs/errors.log");
        die("Erreur interne. Veuillez réessayer plus tard.");
    }
} else {
    die("Accès non autorisé.");
}

$conn->close();
?>
