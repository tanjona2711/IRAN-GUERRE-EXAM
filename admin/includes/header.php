<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?error=Veuillez vous connecter');
    exit;
}

$currentPath = $_SERVER['PHP_SELF'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iran News — Admin</title>
    <link rel="preload" href="/assets/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    </noscript>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Barlow:wght@400;500;600&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Barlow:wght@400;500;600&display=swap"
            rel="stylesheet">
    </noscript>
</head>

<body style="background:#f5f4f0;">

    <header>

        <!-- Barre principale -->
        <div style="background:#fff; border-bottom:1px solid #e5e5e5;">
            <div
                style="max-width:1100px; margin:0 auto; padding:0 20px; display:flex; align-items:center; height:56px;">

                <!-- Logo + label Admin -->
                <a href="../index.php"
                    style="display:flex; align-items:baseline; gap:8px; text-decoration:none; flex-shrink:0; margin-right:32px;">
                    <span
                        style="font-family:'Playfair Display',serif; font-size:22px; font-weight:700; color:#111; letter-spacing:-0.3px;">Iran
                        News</span>
                    <span
                        style="font-family:'Barlow',sans-serif; font-size:10px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#c0392b;">Admin</span>
                </a>

                <!-- Liens nav -->
                <nav style="display:flex; align-items:center; flex:1; height:100%;">
                    <a href="/admin/index.php"
                        style="font-size:11.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; text-decoration:none; padding:0 16px; height:100%; display:flex; align-items:center;
                  color:<?php echo str_contains($currentPath, '/admin/index.php') ? '#c0392b' : '#555'; ?>;
                  border-bottom:2px solid <?php echo str_contains($currentPath, '/admin/index.php') ? '#c0392b' : 'transparent'; ?>;">
                        Tableau de bord
                    </a>
                    <a href="/admin/articles.php"
                        style="font-size:11.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; text-decoration:none; padding:0 16px; height:100%; display:flex; align-items:center;
                  color:<?php echo str_contains($currentPath, '/admin/articles.php') ? '#c0392b' : '#555'; ?>;
                  border-bottom:2px solid <?php echo str_contains($currentPath, '/admin/articles.php') ? '#c0392b' : 'transparent'; ?>;">
                        Articles
                    </a>
                    <a href="/admin/categories.php"
                        style="font-size:11.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; text-decoration:none; padding:0 16px; height:100%; display:flex; align-items:center;
                  color:<?php echo str_contains($currentPath, '/admin/categories.php') ? '#c0392b' : '#555'; ?>;
                  border-bottom:2px solid <?php echo str_contains($currentPath, '/admin/categories.php') ? '#c0392b' : 'transparent'; ?>;">
                        Catégories
                    </a>
                </nav>

                <!-- Infos utilisateur + déconnexion -->
                <div style="display:flex; align-items:center; gap:16px; flex-shrink:0; margin-left:24px;">
                    <div style="display:flex; flex-direction:column; align-items:flex-end;">
                        <span style="font-size:10px; color:#aaa; letter-spacing:0.3px;">Connecté en tant que</span>
                        <span style="font-size:12px; font-weight:600; color:#111;">
                            <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrateur'); ?>
                        </span>
                    </div>
                    <a href="/admin/logout.php"
                        style="font-size:10px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#c0392b; text-decoration:none; border:1px solid #c0392b; padding:4px 10px;">
                        Déconnexion
                    </a>
                </div>

            </div>
        </div>

        <!-- Bandeau Admin -->
        <div style="background:#1a1a1a; padding:7px 0;">
            <div style="max-width:1100px; margin:0 auto; padding:0 20px; display:flex; align-items:center; gap:14px;">
                <span
                    style="background:#c0392b; color:#fff; font-size:10px; font-weight:700; letter-spacing:1.2px; padding:2px 8px; font-family:'Barlow',sans-serif;">ADMIN</span>
                <span
                    style="font-size:12px; font-weight:500; color:rgba(255,255,255,0.45); font-family:'Barlow',sans-serif;">
                    Panneau d'administration · Iran News
                </span>
            </div>
        </div>

    </header>

    <!-- Conteneur principal -->
    <main style="max-width:1100px; margin:0 auto; padding:40px 20px;">