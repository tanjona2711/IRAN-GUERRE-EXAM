<?php
require_once __DIR__ . '/../config/database.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$article = null;
if ($slug !== '') {
    $stmt = $conn->prepare("
        SELECT a.*, c.nom AS categorie_nom
        FROM articles a
        LEFT JOIN categories c ON a.categorie_id = c.id
        WHERE a.slug = ? AND a.statut = 'published'
        LIMIT 1
    ");
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $article = $result->fetch_assoc();
    }
    $stmt->close();
}

// Calcul approximatif du temps de lecture
$readTime = '';
if ($article && !empty($article['contenu'])) {
    $words = str_word_count(strip_tags($article['contenu']));
    $minutes = max(1, round($words / 200));
    $readTime = $minutes . ' min de lecture';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $article && !empty($article['meta_title']) ? htmlspecialchars($article['meta_title']) : ($article ? htmlspecialchars($article['titre']) : 'Article non trouvé'); ?>
    </title>
    <?php if ($article): ?>
        <?php if (!empty($article['meta_description'])): ?>
            <meta name="description" content="<?php echo htmlspecialchars($article['meta_description']); ?>">
        <?php endif; ?>
        <?php if (!empty($article['meta_keywords'])): ?>
            <meta name="keywords" content="<?php echo htmlspecialchars($article['meta_keywords']); ?>">
        <?php endif; ?>
    <?php endif; ?>
    <link rel="preload" href="/assets/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    </noscript>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Barlow:wght@400;500;600&family=Lora:ital,wght@0,400;1,400&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Barlow:wght@400;500;600&family=Lora:ital,wght@0,400;1,400&display=swap"
            rel="stylesheet">
    </noscript>
</head>

<body style="background:#f5f4f0;">

    <?php include __DIR__ . '/includes/header.php'; ?>

    <div style="padding:48px 20px 80px; font-family:'Barlow',sans-serif;">
        <div style="max-width:780px; margin:0 auto;">

            <?php if ($article): ?>

                <!-- Retour -->
                <a href="index.php"
                    style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:#888; text-decoration:none; margin-bottom:36px;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12" />
                        <polyline points="12 19 5 12 12 5" />
                    </svg>
                    Retour aux articles
                </a>

                <!-- Catégorie -->
                <?php if (!empty($article['categorie_nom'])): ?>
                    <div
                        style="font-size:10px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:#c0392b; margin-bottom:14px;">
                        <?php echo htmlspecialchars($article['categorie_nom']); ?>
                    </div>
                <?php endif; ?>

                <!-- Titre -->
                <h1
                    style="font-family:'Playfair Display',serif; font-size:38px; font-weight:900; color:#111; line-height:1.2; margin-bottom:18px;">
                    <?php echo htmlspecialchars($article['titre']); ?>
                </h1>

                <!-- Méta : date + temps de lecture -->
                <div
                    style="display:flex; align-items:center; gap:16px; margin-bottom:32px; padding-bottom:20px; border-bottom:0.5px solid #d5d4d0;">
                    <?php if (!empty($article['created_at'])): ?>
                        <span style="font-size:12px; color:#999;">
                            <?php echo (new DateTime($article['created_at']))->format('d M Y'); ?>
                        </span>
                        <span style="width:3px; height:3px; background:#ccc; border-radius:50%; display:inline-block;"></span>
                    <?php endif; ?>
                    <?php if ($readTime): ?>
                        <span style="font-size:12px; color:#999;"><?php echo $readTime; ?></span>
                    <?php endif; ?>
                </div>

                <!-- Image -->
                <?php
                // Construction du chemin image avec support WebP si disponible
                $imagePath = null;
                if (!empty($article['image'])) {
                    $originalName = htmlspecialchars($article['image']);
                    $baseName = pathinfo($originalName, PATHINFO_FILENAME);
                    $webpDisk = __DIR__ . '/../assets/images/' . $baseName . '.webp';
                    if (file_exists($webpDisk)) {
                        $imagePath = '/assets/images/' . $baseName . '.webp';
                    } else {
                        $imagePath = '/assets/images/' . $originalName;
                    }
                }
                $imageAlt = !empty($article['image_alt'])
                    ? htmlspecialchars($article['image_alt'])
                    : htmlspecialchars($article['titre']);
                ?>
                <?php if ($imagePath): ?>
                    <img src="<?php echo $imagePath; ?>" srcset="<?php echo $imagePath; ?> 1200w"
                        sizes="(max-width: 800px) 100vw, 780px" alt="<?php echo $imageAlt; ?>"
                        style="width:100%; aspect-ratio:16/8; object-fit:cover; display:block; margin-bottom:36px;">
                <?php endif; ?>

                <!-- Résumé en exergue -->
                <?php if (!empty($article['resume'])): ?>
                    <p
                        style="font-family:'Lora',serif; font-size:18px; font-style:italic; color:#444; line-height:1.7; margin-bottom:28px; padding-left:20px; border-left:3px solid #c0392b;">
                        <?php echo htmlspecialchars($article['resume']); ?>
                    </p>
                <?php endif; ?>

                <!-- Contenu -->
                <div style="font-size:16px; color:#333; line-height:1.85; font-family:'Lora',serif;">
                    <?php
                    // On wrap chaque paragraphe dans une balise <p>
                    $paragraphs = array_filter(explode("\n", $article['contenu']));
                    foreach ($paragraphs as $p) {
                        $p = trim($p);
                        if ($p !== '') {
                            echo '<p style="margin-bottom:1.4em;">' . htmlspecialchars($p) . '</p>';
                        }
                    }
                    ?>
                </div>

                <!-- Footer article -->
                <div
                    style="margin-top:48px; padding-top:24px; border-top:0.5px solid #d5d4d0; display:flex; align-items:center; justify-content:space-between;">
                    <a href="index.php"
                        style="display:inline-flex; align-items:center; gap:7px; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#111; text-decoration:none; border-bottom:1.5px solid #111; padding-bottom:2px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12" />
                            <polyline points="12 19 5 12 12 5" />
                        </svg>
                        Tous les articles
                    </a>
                    <span style="font-size:11px; color:#aaa; letter-spacing:0.5px;">Iran News · 2026</span>
                </div>

            <?php else: ?>

                <!-- Article non trouvé -->
                <p style="font-size:14px; color:#888; margin-top:40px;">Article introuvable.</p>
                <a href="index.php"
                    style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#111; text-decoration:none; margin-top:20px; border-bottom:1.5px solid #111; padding-bottom:2px;">
                    ← Retour à l'accueil
                </a>

            <?php endif; ?>

        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="/assets/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>