<?php
require_once __DIR__ . '/../config/database.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "
    SELECT a.id, a.titre, a.slug, a.resume, a.image, a.image_alt,
           a.created_at, c.nom AS categorie
    FROM articles a
    LEFT JOIN categories c ON a.categorie_id = c.id
    WHERE a.statut = 'published'
";

if ($search !== '') {
    $safe = $conn->real_escape_string($search);
    $sql .= " AND (a.titre LIKE '%{$safe}%' OR a.resume LIKE '%{$safe}%')";
}

$sql .= " ORDER BY a.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iran News</title>
    <link rel="preload" href="/assets/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    </noscript>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display&wght@700&family=Barlow:wght@400;500;600&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Playfair+Display&wght@700&family=Barlow:wght@400;500;600&display=swap"
            rel="stylesheet">
    </noscript>
</head>

<body style="background:#f5f4f0;">

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main style="max-width:1100px; margin:0 auto; padding:40px 20px;">

        <!-- En-tête de section -->
        <div
            style="display:flex; align-items:baseline; justify-content:space-between; border-bottom:2px solid #111; padding-bottom:10px; margin-bottom:28px;">
            <span
                style="font-family:'Barlow',sans-serif; font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:#111;">
                <?php echo $search !== '' ? 'Résultats pour : ' . htmlspecialchars($search) : 'Dernières actualités'; ?>
            </span>
            <?php if ($search !== ''): ?>
                <a href="index.php"
                    style="font-size:11px; font-weight:600; color:#aaa; text-decoration:none; letter-spacing:0.5px;">
                    ← Tout afficher
                </a>
            <?php endif; ?>
        </div>

        <!-- Grille d'articles -->
        <div style="display:grid; grid-template-columns:repeat(3, minmax(0,1fr)); gap:24px;">

            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()):
                    // Construction du chemin image avec support WebP si disponible
                    $imagePath = null;
                    if (!empty($row['image'])) {
                        $originalName = htmlspecialchars($row['image']);
                        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
                        $webpDisk = __DIR__ . '/../assets/images/' . $baseName . '.webp';
                        if (file_exists($webpDisk)) {
                            $imagePath = '/assets/images/' . $baseName . '.webp';
                        } else {
                            $imagePath = '/assets/images/' . $originalName;
                        }
                    }
                    $imageAlt = !empty($row['image_alt'])
                        ? htmlspecialchars($row['image_alt'])
                        : htmlspecialchars($row['titre']);
                    $date = !empty($row['created_at'])
                        ? (new DateTime($row['created_at']))->format('d M Y')
                        : '';
                    ?>

                    <article style="background:#fff; transition:transform 0.15s; max-width:360px; margin:0 auto;"
                        onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">

                        <?php if ($imagePath): ?>
                            <img src="<?php echo $imagePath; ?>" srcset="<?php echo $imagePath; ?> 800w"
                                sizes="(max-width: 600px) 100vw, 33vw" alt="<?php echo $imageAlt; ?>" loading="lazy"
                                style="width:100%; aspect-ratio:16/10; object-fit:cover; display:block;">
                        <?php else: ?>
                            <div
                                style="width:100%; aspect-ratio:16/10; background:#e8e8e8; display:flex; align-items:center; justify-content:center;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#bbb" stroke-width="1.5"
                                    stroke-linecap="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                            </div>
                        <?php endif; ?>

                        <div style="padding:16px 18px 20px;">

                            <?php if (!empty($row['categorie'])): ?>
                                <div
                                    style="font-size:10px; font-weight:700; letter-spacing:1.3px; text-transform:uppercase; color:#c0392b; margin-bottom:8px;">
                                    <?php echo htmlspecialchars($row['categorie']); ?>
                                </div>
                            <?php endif; ?>

                            <h2
                                style="font-family:'Playfair Display',serif; font-size:17px; font-weight:700; color:#111; line-height:1.35; margin-bottom:10px;">
                                <?php echo htmlspecialchars($row['titre']); ?>
                            </h2>

                            <p style="font-size:13px; color:#666; line-height:1.6; margin-bottom:14px;
                      display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                                <?php echo htmlspecialchars($row['resume']); ?>
                            </p>

                            <div
                                style="display:flex; align-items:center; justify-content:space-between; border-top:0.5px solid #e8e8e8; padding-top:12px;">
                                <span style="font-size:11px; color:#aaa;"><?php echo $date; ?></span>
                                <a href="index.php?page=article&slug=<?php echo urlencode($row['slug']); ?>"
                                    style="font-size:11px; font-weight:700; letter-spacing:0.8px; text-transform:uppercase; color:#111; text-decoration:none; display:flex; align-items:center; gap:5px;">
                                    Lire
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="5" y1="12" x2="19" y2="12" />
                                        <polyline points="12 5 19 12 12 19" />
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </article>

                <?php endwhile; ?>

            <?php else: ?>
                <p style="color:#888; font-size:14px; grid-column:1/-1;">Aucun article trouvé.</p>
            <?php endif; ?>

        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="/assets/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>