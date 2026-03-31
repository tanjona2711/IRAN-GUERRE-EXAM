<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Diagnostic SQL détaillé</h2>";

// Vérifier directement avec une requête simple
echo "<h3>1. Tous les articles</h3>";
$result = $conn->query("SELECT id, titre, statut, HEX(statut) as statut_hex FROM articles ORDER BY id DESC LIMIT 5");

if ($result) {
    echo "<table style='border-collapse:collapse;'>";
    echo "<tr style='background:#333; color:white;'>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>ID</th>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>Titre</th>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>Statut</th>";
    echo "<th style='border:1px solid #ccc; padding:8px;'>Hex (pour debug)</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td style='border:1px solid #ccc; padding:8px;'>" . $row['id'] . "</td>";
        echo "<td style='border:1px solid #ccc; padding:8px;'>" . htmlspecialchars($row['titre']) . "</td>";
        echo "<td style='border:1px solid #ccc; padding:8px;'><strong>" . (empty($row['statut']) ? "(vide)" : $row['statut']) . "</strong></td>";
        echo "<td style='border:1px solid #ccc; padding:8px; font-family:monospace;'>" . $row['statut_hex'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Erreur: " . $conn->error;
}

echo "<h3>2. ENUM possible pour 'statut'</h3>";
$enumResult = $conn->query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'articles' AND COLUMN_NAME = 'statut'");
if ($enumRow = $enumResult->fetch_assoc()) {
    echo "<p>Type: <code>" . htmlspecialchars($enumRow['COLUMN_TYPE']) . "</code></p>";
}

echo "<h3>3. Test UPDATE direct</h3>";
// Récupérer l'article 5
$article5 = $conn->query("SELECT id FROM articles WHERE id = 5")->fetch_assoc();
if ($article5) {
    $updateQuery = "UPDATE articles SET statut = 'publié' WHERE id = 5";
    if ($conn->query($updateQuery)) {
        echo "<p style='color:green;'>✓ Requête UPDATE exécutée</p>";
        
        // Vérifier immédiatement
        $check = $conn->query("SELECT statut FROM articles WHERE id = 5")->fetch_assoc();
        echo "<p>Statut de l'article 5 après UPDATE: <strong>" . (empty($check['statut']) ? "(vide)" : $check['statut']) . "</strong></p>";
    } else {
        echo "<p style='color:red;'>✗ Erreur UPDATE: " . $conn->error . "</p>";
    }
}
?>
