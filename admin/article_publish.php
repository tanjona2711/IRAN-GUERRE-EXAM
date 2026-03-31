<?php
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt = $conn->prepare("UPDATE articles SET statut = 'published' WHERE id = ?");
    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) {
        die("Erreur lors de la publication : " . $stmt->error);
    }
    $stmt->close();
}

header('Location: articles.php');
exit;
