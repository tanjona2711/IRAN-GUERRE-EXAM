<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Réparation - Articles avec statut vide</h2>";

// Corriger les articles avec statut vide
$query = "UPDATE articles SET statut = 'brouillon' WHERE statut IS NULL OR statut = '' OR statut NOT IN ('publié', 'brouillon')";

if ($conn->query($query)) {
    $affectedRows = $conn->affected_rows;
    echo "<p style='color:green;'>✓ $affectedRows article(s) corrigé(s)</p>";
} else {
    echo "<p style='color:red;'>✗ Erreur: " . $conn->error . "</p>";
}

// Vérifier le statut maintenant
$result = $conn->query("SELECT id, titre, statut FROM articles");
if ($result) {
    echo "<h3>État des articles:</h3>";
    echo "<table style='border-collapse:collapse;'>";
    echo "<tr style='background:#333; color:white;'>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>ID</th>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>Titre</th>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>Statut</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        $color = $row['statut'] === 'publié' ? '#e8f5e9' : '#fff3e0';
        echo "<tr style='background:$color;'>";
        echo "<td style='border:1px solid #ccc; padding:8px;'>" . $row['id'] . "</td>";
        echo "<td style='border:1px solid #ccc; padding:8px;'>" . htmlspecialchars($row['titre']) . "</td>";
        echo "<td style='border:1px solid #ccc; padding:8px;'><strong>" . $row['statut'] . "</strong></td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>
