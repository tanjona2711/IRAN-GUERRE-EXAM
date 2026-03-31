<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Correction définitive - Changement d'ENUM</h2>";

// 1. Changer l'ENUM
$queries = [
    "ALTER TABLE articles MODIFY statut ENUM('published', 'draft') DEFAULT 'draft'",
    "UPDATE articles SET statut = 'published' WHERE statut = 'publié' OR statut LIKE '%publi%'",
    "UPDATE articles SET statut = 'draft' WHERE statut = 'brouillon' OR statut = ''  OR statut IS NULL"
];

foreach ($queries as $query) {
    if ($conn->query($query)) {
        echo "<p style='color:green;'>✓ Requête exécutée: " . substr($query, 0, 50) . "...</p>";
    } else {
        echo "<p style='color:red;'>✗ Erreur: " . $conn->error . "</p>";
    }
}

// 2. Vérifier le nouvel ENUM
echo "<h3>Vérification</h3>";
$enumResult = $conn->query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'articles' AND COLUMN_NAME = 'statut'");
if ($enumRow = $enumResult->fetch_assoc()) {
    echo "<p>Nouvel ENUM: <code>" . htmlspecialchars($enumRow['COLUMN_TYPE']) . "</code></p>";
}

// 3. Afficher les articles
echo "<h3>État des articles</h3>";
$result = $conn->query("SELECT id, titre, statut FROM articles");
echo "<table style='border-collapse:collapse;'>";
echo "<tr style='background:#333; color:white;'>";
echo "<th style='border:1px solid #ccc; padding:8px;'>ID</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Titre</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Statut</th>";
echo "</tr>";

while ($row = $result->fetch_assoc()) {
    $color = $row['statut'] === 'published' ? '#e8f5e9' : '#fff3e0';
    echo "<tr style='background:$color;'>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . $row['id'] . "</td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . htmlspecialchars($row['titre']) . "</td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'><strong>" . $row['statut'] . "</strong></td>";
    echo "</tr>";
}
echo "</table>";
?>
