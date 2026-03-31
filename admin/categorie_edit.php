<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$categorie = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $categorie = $res->fetch_assoc();
    }
    $stmt->close();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE categories SET nom=?, slug=?, description=? WHERE id=?");
        $stmt->bind_param('sssi', $nom, $slug, $description, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (nom, slug, description) VALUES (?,?,?)");
        $stmt->bind_param('sss', $nom, $slug, $description);
    }

    if ($stmt->execute()) {
        header('Location: categories.php');
        exit;
    } else {
        $error = "Erreur lors de l'enregistrement";
    }

    $stmt->close();
}
?>

<div class="container" style="max-width: 700px;">
    <h1 class="h4 mb-3"><?php echo $id > 0 ? 'Éditer une catégorie' : 'Nouvelle catégorie'; ?></h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="post" class="mt-2">
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required
                        value="<?php echo htmlspecialchars($categorie['nom'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" required
                        value="<?php echo htmlspecialchars($categorie['slug'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                        rows="4"><?php echo htmlspecialchars($categorie['description'] ?? ''); ?></textarea>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="categories.php" class="btn btn-outline-secondary">Annuler</a>
                    <button class="btn btn-success">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>