<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Test Final - Publication et Affichage</h2>";

// 1. Publier l'article 5 (le test créé précédemment)
echo "<h3>1. Publication de l'article 5</h3>";
$updateStmt = $conn->prepare("UPDATE articles SET statut = 'published' WHERE id = 5");
if ($updateStmt->execute()) {
    echo "<p style='color:green;'>✓ Article 5 publié</p>";
} else {
    echo "<p style='color:red;'>✗ Erreur: " . $updateStmt->error . "</p>";
}
$updateStmt->close();

// 2. Vérifier que le statut a changé
echo "<h3>2. Vérification du statut</h3>";
$checkStmt = $conn->prepare("SELECT id, titre, statut FROM articles WHERE id = 5");
$checkStmt->execute();
$result = $checkStmt->get_result();
if ($row = $result->fetch_assoc()) {
    echo "<p>Statut de l'article 5: <strong style='color:" . ($row['statut'] === 'published' ? 'green' : 'red') . ";'>" . $row['statut'] . "</strong></p>";
    echo "<p>Titre: " . htmlspecialchars($row['titre']) . "</p>";
}
$checkStmt->close();

// 3. Vérifier que la page d'accueil le récupère
echo "<h3>3. Requête page d'accueil</h3>";
$homeStmt = $conn->prepare("
    SELECT a.id, a.titre, a.slug
    FROM articles a
    WHERE a.statut = 'published'
    ORDER BY a.created_at DESC
");
$homeStmt->execute();
$homeResult = $homeStmt->get_result();

$homeCount = $homeResult->num_rows;
if ($homeCount > 0) {
    echo "<p style='color:green;'>✓ Articles publiés trouvés: <strong>$homeCount</strong></p>";
    echo "<ul>";
    while ($row = $homeResult->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['titre']) . " (slug: " . $row['slug'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red;'>✗ Aucun article publié trouvé</p>";
}
$homeStmt->close();

// 4. Afficher tous les articles
echo "<h3>4. État complet des articles</h3>";
$allStmt = $conn->prepare("SELECT id, titre, statut FROM articles ORDER BY id DESC");
$allStmt->execute();
$allResult = $allStmt->get_result();

echo "<table style='border-collapse:collapse;'>";
echo "<tr style='background:#333; color:white;'>";
echo "<th style='border:1px solid #ccc; padding:8px;'>ID</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Titre</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Statut</th>";
echo "</tr>";

while ($row = $allResult->fetch_assoc()) {
    $color = $row['statut'] === 'published' ? '#e8f5e9' : '#fff3e0';
    echo "<tr style='background:$color;'>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . $row['id'] . "</td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . htmlspecialchars($row['titre']) . "</td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'><strong>" . $row['statut'] . "</strong></td>";
    echo "</tr>";
}
echo "</table>";

$allStmt->close();

echo "<hr style='margin:20px 0;'>";
echo "<h3>Liens de test</h3>";
echo "<p>";
echo "<a href='articles.php' style='padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:4px; margin-right:10px;'>Voir articles en admin</a>";
echo "<a href='../../index.php' style='padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:4px;'>Voir page d'accueil</a>";
echo "</p>";
?>
