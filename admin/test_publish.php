<?php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Test complet - Création et publication d'article</h2>";

// 1. Créer un article de test
echo "<h3>1. Création d'article de test</h3>";

$titre = "Article Test " . date('Y-m-d H:i:s');
$slug = "article-test-" . time();
$resume = "Ceci est un article de test pour vérifier la publication.";
$contenu = "Contenu complet de l'article de test. Lorem ipsum dolor sit amet.";
$statut = "brouillon";
$categorie_id = null;

$stmt = $conn->prepare("INSERT INTO articles (titre, slug, resume, contenu, statut, categorie_id) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param('sssss' . (is_null($categorie_id) ? 'i' : 'i'), $titre, $slug, $resume, $contenu, $statut, $categorie_id);

if ($stmt->execute()) {
    $articleId = $conn->insert_id;
    echo "<p style='color:green;'>✓ Article créé avec l'ID: <strong>$articleId</strong></p>";
    echo "<p>Titre: <strong>" . htmlspecialchars($titre) . "</strong></p>";
} else {
    echo "<p style='color:red;'>✗ Erreur: " . $stmt->error . "</p>";
    exit;
}
$stmt->close();

// 2. Vérifier l'article en brouillon
echo "<h3>2. Vérification avant publication</h3>";
$checkStmt = $conn->prepare("SELECT id, titre, statut FROM articles WHERE id = ?");
$checkStmt->bind_param('i', $articleId);
$checkStmt->execute();
$result = $checkStmt->get_result();
if ($row = $result->fetch_assoc()) {
    echo "<p>Statut avant: <strong style='color:orange;'>" . $row['statut'] . "</strong></p>";
}
$checkStmt->close();

// 3. Publier l'article
echo "<h3>3. Publication de l'article</h3>";
$pubStmt = $conn->prepare("UPDATE articles SET statut = 'publié' WHERE id = ?");
$pubStmt->bind_param('i', $articleId);

if ($pubStmt->execute()) {
    echo "<p style='color:green;'>✓ Article publié</p>";
} else {
    echo "<p style='color:red;'>✗ Erreur: " . $pubStmt->error . "</p>";
}
$pubStmt->close();

// 4. Vérifier l'article après publication
echo "<h3>4. Vérification après publication</h3>";
$checkStmt2 = $conn->prepare("SELECT id, titre, statut FROM articles WHERE id = ?");
$checkStmt2->bind_param('i', $articleId);
$checkStmt2->execute();
$result2 = $checkStmt2->get_result();
if ($row = $result2->fetch_assoc()) {
    echo "<p>Statut après: <strong style='color:green;'>" . $row['statut'] . "</strong></p>";
}
$checkStmt2->close();

// 5. Vérifier si l'article s'affiche sur la page d'accueil
echo "<h3>5. Vérification page d'accueil</h3>";
$homeQuery = "SELECT id, titre, slug FROM articles WHERE statut = 'publié' ORDER BY created_at DESC";
$homeResult = $conn->query($homeQuery);

if ($homeResult && $homeResult->num_rows > 0) {
    echo "<p style='color:green;'>✓ Articles visibles sur l'accueil: " . $homeResult->num_rows . "</p>";
    echo "<ul>";
    while ($row = $homeResult->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['titre']) . " (slug: " . $row['slug'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red;'>✗ Aucun article trouvé sur l'accueil</p>";
}

echo "<hr>";
echo "<p><a href='articles.php' style='padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:4px;'>Retour aux articles</a></p>";
echo "<p><a href='../../index.php' style='padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:4px;'>Voir la page d'accueil</a></p>";
?>
