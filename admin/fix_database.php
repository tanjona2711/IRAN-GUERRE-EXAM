<?php
require_once __DIR__ . '/../config/database.php';

$query = "ALTER TABLE articles MODIFY statut ENUM('publié', 'brouillon') DEFAULT 'brouillon'";

if ($conn->query($query)) {
    echo "<h2 style='color:green;'>✓ Base de données corrigée !</h2>";
    echo "<p>L'ENUM 'statut' a été mis à jour de 'publi' à 'publié'</p>";
} else {
    echo "<h2 style='color:red;'>✗ Erreur: " . $conn->error . "</h2>";
}

// Vérifier le type maintenant
$result = $conn->query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'articles' AND COLUMN_NAME = 'statut'");
if ($row = $result->fetch_assoc()) {
    echo "<p>Nouveau type: <code>" . $row['COLUMN_TYPE'] . "</code></p>";
}
?>
