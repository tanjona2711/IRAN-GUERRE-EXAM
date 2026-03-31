<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Traitement du formulaire de login (POST depuis login.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, nom, email, password FROM admins WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $admin = $res->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            // Auth ok : on remplit la session et on reste sur le dashboard
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['nom'];
            $_SESSION['admin_email'] = $admin['email'];
        } else {
            // Mauvais mot de passe
            header('Location: login.php?error=Identifiants invalides');
            exit;
        }
    } else {
        // Email inconnu
        header('Location: login.php?error=Identifiants invalides');
        exit;
    }

    $stmt->close();
}

// Protection de la page admin : si pas connecté, on renvoie vers login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php?error=Veuillez vous connecter');
    exit;
}

// --- Récupération de quelques stats pour le dashboard ---

// Nombre total d'articles
$nbArticles = 0;
$res = $conn->query("SELECT COUNT(*) AS c FROM articles");
if ($res && $row = $res->fetch_assoc()) {
    $nbArticles = (int) $row['c'];
}

// Nombre d'articles publiés
$nbArticlesPublies = 0;
$res = $conn->query("SELECT COUNT(*) AS c FROM articles WHERE statut = 'publié'");
if ($res && $row = $res->fetch_assoc()) {
    $nbArticlesPublies = (int) $row['c'];
}

// Nombre de catégories
$nbCategories = 0;
$res = $conn->query("SELECT COUNT(*) AS c FROM categories");
if ($res && $row = $res->fetch_assoc()) {
    $nbCategories = (int) $row['c'];
}

// Nombre d'admins
$nbAdmins = 0;
$res = $conn->query("SELECT COUNT(*) AS c FROM admins");
if ($res && $row = $res->fetch_assoc()) {
    $nbAdmins = (int) $row['c'];
}

// Derniers articles
$dernierArticles = [];
$res = $conn->query("SELECT a.id, a.titre, a.statut, a.created_at, c.nom AS categorie FROM articles a LEFT JOIN categories c ON a.categorie_id = c.id ORDER BY a.created_at DESC LIMIT 5");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $dernierArticles[] = $row;
    }
}

// Derniers admins créés
$dernierAdmins = [];
$res = $conn->query("SELECT id, nom, email, created_at FROM admins ORDER BY created_at DESC LIMIT 5");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $dernierAdmins[] = $row;
    }
}

// On inclut le layout (navbar admin)
require __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 1100px;">
    <h1 class="h4 mb-3">Tableau de bord</h1>
    <p class="text-muted small mb-4">Vue d'ensemble de l'activité éditoriale.</p>

    <!-- Cards de stats -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Articles</div>
                    <div class="h4 mb-0"><?php echo $nbArticles; ?></div>
                    <div class="text-muted small mt-1">Total</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Publiés</div>
                    <div class="h4 mb-0"><?php echo $nbArticlesPublies; ?></div>
                    <div class="text-muted small mt-1">Articles en ligne</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Catégories</div>
                    <div class="h4 mb-0"><?php echo $nbCategories; ?></div>
                    <div class="text-muted small mt-1">Thématiques</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Administrateurs</div>
                    <div class="h4 mb-0"><?php echo $nbAdmins; ?></div>
                    <div class="text-muted small mt-1">Comptes actifs</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Derniers articles -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h2 class="h6 mb-0">Derniers articles</h2>
                    <a href="articles.php" class="small">Voir tous</a>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($dernierArticles)): ?>
                        <table class="table mb-0 align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>Titre</th>
                                    <th>Catégorie</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dernierArticles as $art): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($art['titre']); ?></td>
                                        <td><?php echo htmlspecialchars($art['categorie'] ?? '—'); ?></td>
                                        <td>
                                            <?php if ($art['statut'] === 'publié'): ?>
                                                <span class="badge bg-success">Publié</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Brouillon</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?php echo htmlspecialchars($art['created_at']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted small p-3 mb-0">Aucun article pour le moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Derniers admins -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 mb-0">Derniers administrateurs</h2>
                </div>
                <div class="card-body small">
                    <?php if (!empty($dernierAdmins)): ?>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($dernierAdmins as $adm): ?>
                                <li class="mb-3">
                                    <div class="fw-semibold"><?php echo htmlspecialchars($adm['nom']); ?></div>
                                    <div class="text-muted"><?php echo htmlspecialchars($adm['email']); ?></div>
                                    <?php if (!empty($adm['created_at'])): ?>
                                        <div class="text-muted small">Inscrit le
                                            <?php echo htmlspecialchars($adm['created_at']); ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">Aucun compte admin trouvé.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>