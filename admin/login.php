<?php
session_start();

// Si déjà connecté, on redirige vers le dashboard admin
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Récupération d'un éventuel message d'erreur passé en GET
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Assets globaux -->
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <title>Connexion admin</title>
</head>

<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="mb-2 text-center fw-semibold">Espace admin</h2>
                        <p class="text-muted small text-center mb-4">Connexion à l'interface d'administration</p>

                        <?php if ($error): ?>
                            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form action="index.php" method="post" class="mt-2">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button class="btn btn-danger w-100">Se connecter</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="register.php" class="small">Pas encore de compte ? Créer un compte admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>