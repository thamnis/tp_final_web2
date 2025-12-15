<?php
require_once 'connect_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $db = new Database();
    $conn = $db->getConnection();
    $id = intval($_POST['id']);

    try {
        $stmt = $conn->prepare("DELETE FROM suscribers WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: get_phros.php');
    } catch (PDOException $e) {
        die('Erreur lors de la suppression de l\'utilisateur : ' . $e->getMessage());
    }
}
