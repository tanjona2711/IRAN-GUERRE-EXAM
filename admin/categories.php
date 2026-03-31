<?php
require_once __DIR__ . '/../config/database.php';

// Recherche / filtre catégories
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT id, nom, slug, created_at FROM categories";
if ($search !== '') {
    $like = '%' . $conn->real_escape_string($search) . '%';
    $sql .= " WHERE nom LIKE '$like' OR slug LIKE '$like'";
}
// Tri par nom A-Z par défaut
$sql .= " ORDER BY nom ASC";
$result = $conn->query($sql);

require __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
        <div>
            <h1 class="h4 mb-1">Catégories</h1>
            <p class="text-muted small mb-0">Organisez les thèmes de vos articles.</p>
        </div>
        <a href="categorie_edit.php" class="btn btn-primary btn-sm">Nouvelle catégorie</a>
    </div>

    <form method="get" class="mb-3">
        <div class="d-flex flex-wrap gap-2">
            <div class="input-group input-group-sm" style="max-width: 420px;">
                <span class="input-group-text bg-dark border-dark text-white-50">
                    <img src="/assets/icon/search.png" alt="Rechercher" style="width:12px;height:12px;">
                </span>
                <input type="text" name="q" class="form-control bg-dark text-white border-dark"
                    placeholder="Filtrer par nom de catégorie" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button class="btn btn-outline-secondary btn-sm" type="submit">Rechercher</button>
            <?php if ($search !== ''): ?>
                <a href="categories.php" class="btn btn-link btn-sm">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0 small" style="--bs-table-cell-padding-y: 0.6rem;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Créée le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                                <td><?php echo htmlspecialchars($row['slug']); ?></td>
                                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                <td class="text-nowrap d-flex gap-1">
                                    <a href="categorie_edit.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                        title="Éditer">
                                        <img src="/assets/icon/edit.png" alt="Éditer" style="width:14px;height:14px;">
                                    </a>
                                    <a href="categorie_delete.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                        title="Supprimer" onclick="return confirm('Supprimer cette catégorie ?');">
                                        <img src="/assets/icon/trash.png" alt="Supprimer" style="width:14px;height:14px;">
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Aucune catégorie</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>