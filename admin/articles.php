<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/header.php';

// Recherche + filtre de statut
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$statusFilter = isset($_GET['statut']) ? trim($_GET['statut']) : '';

$sql = "SELECT a.id, a.titre, a.slug, a.statut, a.created_at, c.nom AS categorie
        FROM articles a
        LEFT JOIN categories c ON a.categorie_id = c.id";

$conditions = [];
if ($search !== '') {
    $like = '%' . $conn->real_escape_string($search) . '%';
    $conditions[] = "(a.titre LIKE '$like' OR a.slug LIKE '$like' OR c.nom LIKE '$like')";
}
if ($statusFilter === 'published' || $statusFilter === 'draft') {
    $statusEscaped = $conn->real_escape_string($statusFilter);
    $conditions[] = "a.statut = '$statusEscaped'";
}
if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

// Tri ascendant par date de création
$sql .= " ORDER BY a.created_at ASC";
$result = $conn->query($sql);
?>

<div class="container" style="max-width: 1100px;">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
        <div>
            <h1 class="h4 mb-1">Articles</h1>
            <p class="text-muted small mb-0">Gérez le contenu publié sur Iran News.</p>
        </div>
        <a href="article_edit.php" class="btn btn-primary btn-sm">Nouvel article</a>
    </div>

    <form method="get" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="input-group input-group-sm">
                    <span class="input-group-text border-dark">
                        <img src="/assets/icon/search.png" alt="Rechercher" style="width:12px;height:12px;">
                    </span>
                    <input type="text" name="q" class="form-control border-dark"
                        placeholder="Filtrer par titre d'article" value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="statut" class="form-select form-select-sm border-dark">
                    <option value="">Tous les statuts</option>
                    <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Publié</option>
                    <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Brouillon
                    </option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2 justify-content-end">
                <button class="btn btn-outline-secondary btn-sm" type="submit">Filtrer</button>
                <?php if ($search !== '' || $statusFilter !== ''): ?>
                    <a href="articles.php" class="btn btn-link btn-sm">Réinitialiser</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0 small" style="--bs-table-cell-padding-y: 0.6rem;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['titre']); ?></td>
                                <td><?php echo htmlspecialchars($row['categorie'] ?? '-'); ?></td>
                                <td><span
                                        class="badge bg-<?php echo $row['statut'] === 'published' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars($row['statut'] === 'published' ? 'Publié' : 'Brouillon'); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                <td class="text-nowrap d-flex gap-1">
                                    <a href="article_edit.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                        title="Éditer">
                                        <img src="/assets/icon/edit.png" alt="Éditer" style="width:14px;height:14px;">
                                    </a>
                                    <a href="article_delete.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                        title="Supprimer" onclick="return confirm('Supprimer cet article ?');">
                                        <img src="/assets/icon/trash.png" alt="Supprimer" style="width:14px;height:14px;">
                                    </a>
                                    <?php if ($row['statut'] !== 'published'): ?>
                                        <a href="article_publish.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-sm btn-success d-flex align-items-center justify-content-center"
                                            title="Publier">
                                            <img src="/assets/icon/save.png" alt="Publier" style="width:14px;height:14px;">
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($row['statut'] === 'published'): ?>
                                        <a href="article_unpublish.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-sm btn-warning d-flex align-items-center justify-content-center"
                                            title="Dépublier">
                                            <img src="/assets/icon/unshare.png" alt="Dépublier" style="width:14px;height:14px;">
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Aucun article</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>