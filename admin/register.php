<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Si déjà connecté, on peut rediriger vers le dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($nom === '' || $email === '' || $password === '' || $password_confirm === '') {
        $error = 'Veuillez remplir tous les champs';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide";
    } elseif ($password !== $password_confirm) {
        $error = 'Les mots de passe ne correspondent pas';
    } else {
        // Vérifier que l'email n'existe pas déjà
        $stmt = $conn->prepare('SELECT id FROM admins WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $error = 'Un compte avec cet email existe déjà';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = $conn->prepare('INSERT INTO admins (nom, email, password) VALUES (?,?,?)');
            $stmtInsert->bind_param('sss', $nom, $email, $hash);

            if ($stmtInsert->execute()) {
                $success = 'Compte admin créé avec succès. Vous pouvez maintenant vous connecter.';
            } else {
                $error = "Erreur lors de la création du compte";
            }

            $stmtInsert->close();
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <title>Inscription Admin</title>
</head>

<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="mb-2 text-center fw-semibold">Créer un compte admin</h2>
                        <p class="text-muted small text-center mb-4">Accès réservé à l'équipe éditoriale</p>

                        <?php if ($error): ?>
                            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success py-2 small"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>

                        <form action="register.php" method="post" class="mt-2">
                            <div class="mb-3">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control" required
                                    value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required
                                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirmer le mot de passe</label>
                                <input type="password" name="password_confirm" class="form-control" required>
                            </div>
                            <button class="btn btn-success w-100">S'inscrire</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="login.php" class="small">Déjà un compte ? Se connecter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>