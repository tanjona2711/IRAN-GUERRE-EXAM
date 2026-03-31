<?php
require_once __DIR__ . '/config/database.php';

echo "<h1>Diagnostic - Articles</h1>";

// Vérifier tous les articles
$result = $conn->query("SELECT id, titre, slug, statut, resume, created_at FROM articles");

if ($result && $result->num_rows > 0) {
    echo "<p><strong>Nombre total d'articles:</strong> " . $result->num_rows . "</p>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Titre</th><th>Slug</th><th>Statut</th><th>Résumé (premiers 50 car)</th><th>Créé</th></tr>";

    while ($row = $result->fetch_assoc()) {
        $resume = !empty($row['resume']) ? substr($row['resume'], 0, 50) . '...' : '(vide)';
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['titre']) . "</td>";
        echo "<td>" . htmlspecialchars($row['slug']) . "</td>";
        echo "<td><strong>" . htmlspecialchars($row['statut']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($resume) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Compter les articles publiés
    $pubResult = $conn->query("SELECT COUNT(*) as total FROM articles WHERE statut = 'publié'");
    $pubRow = $pubResult->fetch_assoc();
    echo "<p><strong>Articles publiés:</strong> " . $pubRow['total'] . "</p>";
} else {
    echo "<p>Aucun article trouvé dans la base de données!</p>";
}

$conn->close();
?>
