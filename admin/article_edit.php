<?php
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$article = null;
// dossier de destination pour les images d'articles
// Dans ce projet, il y a deux emplacements :
// - public/assets/images (pour le front)
// - assets/images (à la racine, existant avec f1.jpg, f2.jpg, f3.jpg)
// On va utiliser le dossier racine assets/images pour l'upload afin d'être cohérent.
$uploadDir = __DIR__ . '/../assets/images/';

// Charger les catégories pour le select
$catsResult = $conn->query("SELECT id, nom FROM categories ORDER BY nom ASC");

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $article = $res->fetch_assoc();
    }
    $stmt->close();
}

// Traitement du formulaire (avant d'envoyer le moindre HTML)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $resume = trim($_POST['resume'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    // le champ texte "image" pourra toujours être utilisé comme fallback
    $image = trim($_POST['image'] ?? '');
    $image_alt = trim($_POST['image_alt'] ?? '');
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $meta_keywords = trim($_POST['meta_keywords'] ?? '');
    $categorie_id = !empty($_POST['categorie_id']) ? (int) $_POST['categorie_id'] : null;
    $statut = $_POST['statut'] ?? 'draft';

    // Gestion de l'upload d'image : on stocke le fichier dans assets/images
    // et seulement le nom du fichier en base de données.
    if (!empty($_FILES['image_file']['name'] ?? '')) {
        // sécuriser le nom du fichier
        $originalName = basename($_FILES['image_file']['name']);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        // slug + timestamp pour éviter les conflits
        $safeBase = preg_replace('~[^a-zA-Z0-9_-]+~', '-', strtolower($baseName));
        $fileName = $safeBase . '-' . time() . ($extension ? '.' . $extension : '');

        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }

        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
            // on écrase la valeur texte par le nom du fichier réellement uploadé
            $image = $fileName;
        } else {
            $error = "Erreur lors du téléchargement de l'image.";
        }
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE articles SET titre=?, slug=?, resume=?, contenu=?, image=?, image_alt=?, meta_title=?, meta_description=?, meta_keywords=?, categorie_id=?, statut=? WHERE id=?");
        $stmt->bind_param('sssssssssssi', $titre, $slug, $resume, $contenu, $image, $image_alt, $meta_title, $meta_description, $meta_keywords, $categorie_id, $statut, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO articles (titre, slug, resume, contenu, image, image_alt, meta_title, meta_description, meta_keywords, categorie_id, statut) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssssis', $titre, $slug, $resume, $contenu, $image, $image_alt, $meta_title, $meta_description, $meta_keywords, $categorie_id, $statut);
    }

    if ($stmt->execute()) {
        header('Location: articles.php');
        exit;
    } else {
        $error = "Erreur lors de l'enregistrement";
    }

    $stmt->close();
}

// Après traitement éventuel du POST, on peut envoyer le header HTML
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 900px;">
    <div class="card border-0 shadow-sm" style="background-color:#0b1120; border-radius: 12px;">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h4 mb-1 text-white"><?php echo $id > 0 ? 'Éditer un article' : 'Nouvel article'; ?></h1>
                    <p class="mb-0 text-white-50 small">Rédigez un article clair et concis, avec une belle image de
                        couverture.</p>
                </div>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger mb-4"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="row g-4">
                <div class="col-md-7 border-end border-secondary border-opacity-25 pe-md-4">
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Titre</label>
                        <input type="text" name="titre"
                            class="form-control form-control-sm bg-transparent text-white border-secondary" required
                            value="<?php echo htmlspecialchars($article['titre'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Slug</label>
                        <input type="text" name="slug"
                            class="form-control form-control-sm bg-transparent text-white border-secondary" required
                            value="<?php echo htmlspecialchars($article['slug'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Résumé</label>
                        <textarea name="resume"
                            class="form-control form-control-sm bg-transparent text-white border-secondary"
                            rows="3"><?php echo htmlspecialchars($article['resume'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-white-50 small">Contenu</label>
                        <textarea name="contenu"
                            class="form-control form-control-sm bg-transparent text-white border-secondary" rows="10"
                            required><?php echo htmlspecialchars($article['contenu'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="col-md-5 ps-md-4">
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Image de couverture</label>
                        <input type="file" name="image_file"
                            class="form-control form-control-sm bg-transparent text-white border-secondary">
                        <div class="form-text text-white-50 small">Les images sont stockées dans
                            <code>assets/images</code>. Seul le nom du fichier est enregistré.
                        </div>
                        <?php if (!empty($article['image'])): ?>
                            <div class="mt-2 small text-white-50">Image actuelle : <span
                                    class="text-white"><?php echo htmlspecialchars($article['image']); ?></span></div>
                            <div class="mt-2">
                                <img src="/assets/images/<?php echo htmlspecialchars($article['image']); ?>" alt="aperçu"
                                    class="img-fluid rounded border border-secondary border-opacity-25">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Texte alternatif de l'image</label>
                        <input type="text" name="image_alt"
                            class="form-control form-control-sm bg-transparent text-white border-secondary"
                            value="<?php echo htmlspecialchars($article['image_alt'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Catégorie</label>
                        <select name="categorie_id"
                            class="form-select form-select-sm bg-transparent text-white border-secondary">
                            <option value="">-- Aucune --</option>
                            <?php if ($catsResult && $catsResult->num_rows > 0): ?>
                                <?php while ($cat = $catsResult->fetch_assoc()): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo !empty($article['categorie_id']) && (int) $article['categorie_id'] === (int) $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nom']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Statut</label>
                        <select name="statut"
                            class="form-select form-select-sm bg-transparent text-white border-secondary">
                            <option value="draft" <?php echo ($article['statut'] ?? '') === 'draft' ? 'selected' : ''; ?>>Brouillon</option>
                            <option value="published" <?php echo ($article['statut'] ?? '') === 'published' ? 'selected' : ''; ?>>Publié</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Meta title</label>
                        <input type="text" name="meta_title"
                            class="form-control form-control-sm bg-transparent text-white border-secondary"
                            value="<?php echo htmlspecialchars($article['meta_title'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Meta description</label>
                        <textarea name="meta_description"
                            class="form-control form-control-sm bg-transparent text-white border-secondary"
                            rows="2"><?php echo htmlspecialchars($article['meta_description'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Meta keywords</label>
                        <input type="text" name="meta_keywords"
                            class="form-control form-control-sm bg-transparent text-white border-secondary"
                            value="<?php echo htmlspecialchars($article['meta_keywords'] ?? ''); ?>">
                    </div>

                    <div class="d-flex gap-2 justify-content-end mt-3">
                        <a href="articles.php" class="btn btn-outline-secondary btn-sm">Annuler</a>
                        <button class="btn btn-success btn-sm px-3">Enregistrer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>