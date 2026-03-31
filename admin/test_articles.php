<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/header.php';

echo "<div style='max-width:1000px; margin:0 auto; padding:20px;'>";
echo "<h2>Test - Articles en base de données</h2>";

// Récupérer TOUS les articles
$result = $conn->query("SELECT * FROM articles ORDER BY id DESC");

if ($result) {
    echo "<p><strong>Total articles:</strong> " . $result->num_rows . "</p>";
    
    echo "<table style='width:100%; border-collapse:collapse;'>";
    echo "<tr style='background:#f0f0f0;'>";
    echo "<th style='border:1px solid #ccc; padding:10px; text-align:left;'>ID</th>";
    echo "<th style='border:1px solid #ccc; padding:10px; text-align:left;'>Titre</th>";
    echo "<th style='border:1px solid #ccc; padding:10px; text-align:left;'>Slug</th>";
    echo "<th style='border:1px solid #ccc; padding:10px; text-align:left;'>Statut</th>";
    echo "<th style='border:1px solid #ccc; padding:10px; text-align:left;'>Résumé</th>";
    echo "<th style='border:1px solid #ccc; padding:10px; text-align:left;'>Créé</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td style='border:1px solid #ccc; padding:10px;'>" . $row['id'] . "</td>";
        echo "<td style='border:1px solid #ccc; padding:10px;'>" . htmlspecialchars($row['titre']) . "</td>";
        echo "<td style='border:1px solid #ccc; padding:10px;'>" . htmlspecialchars($row['slug']) . "</td>";
        echo "<td style='border:1px solid #ccc; padding:10px;'><strong style='color:" . ($row['statut'] === 'publié' ? 'green' : 'red') . ";'>" . $row['statut'] . "</strong></td>";
        echo "<td style='border:1px solid #ccc; padding:10px;'>" . substr(htmlspecialchars($row['resume']), 0, 50) . "...</td>";
        echo "<td style='border:1px solid #ccc; padding:10px;'>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Erreur: " . $conn->error;
}

echo "</div>";
require_once __DIR__ . '/includes/footer.php';
?>
