<?php
require_once __DIR__ . '/../config/database.php';

// Test 1: Vérifier la connexion
echo "<h2>1. Connexion à la base de données</h2>";
if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
} else {
    echo "<p style='color:green;'>✓ Connecté à la base de données</p>";
}

// Test 2: Vérifier les articles
echo "<h2>2. Articles en base de données</h2>";
$result = $conn->query("SELECT id, titre, statut, created_at FROM articles ORDER BY id DESC");
if (!$result) {
    die("Erreur SQL: " . $conn->error);
}

$totalArticles = $result->num_rows;
echo "<p>Total articles: <strong>$totalArticles</strong></p>";

$publishedCount = 0;
$articles = [];
while ($row = $result->fetch_assoc()) {
    $articles[] = $row;
    if ($row['statut'] === 'publié') {
        $publishedCount++;
    }
}

echo "<p>Articles publiés: <strong style='color:green;'>$publishedCount</strong></p>";
echo "<p>Articles en brouillon: <strong style='color:orange;'>" . ($totalArticles - $publishedCount) . "</strong></p>";

// Test 3: Afficher les articles
echo "<h2>3. Détails des articles</h2>";
echo "<table style='width:100%; border-collapse:collapse; font-family:monospace;'>";
echo "<tr style='background:#333; color:white;'>";
echo "<th style='border:1px solid #ccc; padding:8px;'>ID</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Titre</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Statut</th>";
echo "<th style='border:1px solid #ccc; padding:8px;'>Créé</th>";
echo "</tr>";

foreach ($articles as $art) {
    $color = $art['statut'] === 'publié' ? '#e8f5e9' : '#fff3e0';
    echo "<tr style='background:$color;'>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . $art['id'] . "</td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . htmlspecialchars($art['titre']) . "</td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'><strong>" . $art['statut'] . "</strong></td>";
    echo "<td style='border:1px solid #ccc; padding:8px;'>" . $art['created_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test 4: Vérifier la requête SQL de la page d'accueil
echo "<h2>4. Requête page d'accueil (SELECT articles publiés)</h2>";
$homeQuery = "
SELECT a.id, a.titre, a.slug, a.resume, a.image, a.image_alt,
       a.created_at, c.nom AS categorie
FROM articles a
LEFT JOIN categories c ON a.categorie_id = c.id
WHERE a.statut = 'publié'
ORDER BY a.created_at DESC
";

$homeResult = $conn->query($homeQuery);
if (!$homeResult) {
    echo "<p style='color:red;'>✗ Erreur: " . $conn->error . "</p>";
} else {
    $homeCount = $homeResult->num_rows;
    echo "<p style='color:green;'>✓ Requête OK</p>";
    echo "<p>Articles affichés sur l'accueil: <strong>$homeCount</strong></p>";
    
    if ($homeCount > 0) {
        echo "<ul>";
        while ($row = $homeResult->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($row['titre']) . "</li>";
        }
        echo "</ul>";
    }
}

// Test 5: Vérifier les statuts possibles
echo "<h2>5. Valeurs d'ENUM pour 'statut'</h2>";
$info = $conn->query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'articles' AND COLUMN_NAME = 'statut'");
if ($row = $info->fetch_assoc()) {
    echo "<p>Type: <code>" . $row['COLUMN_TYPE'] . "</code></p>";
}

echo "<h2>6. Test de mise à jour manuelle</h2>";
if (!empty($_GET['test_id'])) {
    $testId = (int)$_GET['test_id'];
    $stmt = $conn->prepare("UPDATE articles SET statut = 'publié' WHERE id = ?");
    $stmt->bind_param('i', $testId);
    if ($stmt->execute()) {
        echo "<p style='color:green;'>✓ Statut de l'article #$testId mis à jour à 'publié'</p>";
        echo "<a href='admin_test.php'>Rafraîchir</a>";
    } else {
        echo "<p style='color:red;'>✗ Erreur: " . $stmt->error . "</p>";
    }
    $stmt->close();
} else if ($totalArticles > 0 && $publishedCount < $totalArticles) {
    $draftArticle = null;
    foreach ($articles as $art) {
        if ($art['statut'] === 'brouillon') {
            $draftArticle = $art;
            break;
        }
    }
    if ($draftArticle) {
        echo "<p>Article en brouillon trouvé: <strong>" . $draftArticle['titre'] . "</strong></p>";
        echo "<a href='admin_test.php?test_id=" . $draftArticle['id'] . "' style='padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:4px;'>Cliquer pour publier (test)</a>";
    }
}

?>
