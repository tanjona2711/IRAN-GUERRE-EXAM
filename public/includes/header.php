<header>

  <!-- Barre principale -->
  <div style="border-bottom: 1px solid #e5e5e5;">
    <div
      style="max-width:1100px; margin:0 auto; padding:0 20px; display:flex; align-items:center; justify-content:space-between; height:56px; gap:16px; position:relative;">

      <!-- Logo -->
      <a href="index.php"
        style="font-family:'Playfair Display',serif; font-size:22px; font-weight:700; color:#111; text-decoration:none; letter-spacing:-0.3px; flex-shrink:0;">
        Iran News
      </a>

      <!-- Bouton burger (mobile uniquement) -->
      <button type="button" aria-label="Ouvrir le menu"
        style="display:none; background:none; border:none; padding:4px; margin-left:auto; cursor:pointer;"
        class="header-toggle">
        <span style="display:block; width:20px; height:2px; background:#111; margin-bottom:4px;"></span>
        <span style="display:block; width:20px; height:2px; background:#111; margin-bottom:4px;"></span>
        <span style="display:block; width:20px; height:2px; background:#111;"></span>
      </button>

      <!-- Navigation -->
      <?php
      $currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';
      ?>
      <nav style="display:flex; align-items:center; flex:1; justify-content:center; height:100%; gap:4px;"
        class="header-nav">
        <a href="index.php?page=home"
          style="font-size:11.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; padding:0 16px; height:100%; display:flex; align-items:center; text-decoration:none; <?php echo $currentPage === 'home' ? 'color:#c0392b;border-bottom:2px solid #c0392b;' : 'color:#555;border-bottom:2px solid transparent;'; ?>">
          Accueil
        </a>
        <a href="index.php?page=categorie"
          style="font-size:11.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; padding:0 16px; height:100%; display:flex; align-items:center; text-decoration:none; <?php echo $currentPage === 'categorie' ? 'color:#c0392b;border-bottom:2px solid #c0392b;' : 'color:#555;border-bottom:2px solid transparent;'; ?>">
          Catégories
        </a>
        <a href="index.php?page=contact"
          style="font-size:11.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; padding:0 16px; height:100%; display:flex; align-items:center; text-decoration:none; <?php echo $currentPage === 'contact' ? 'color:#c0392b;border-bottom:2px solid #c0392b;' : 'color:#555;border-bottom:2px solid transparent;'; ?>">
          Contact
        </a>
      </nav>

      <!-- Lien admin + barre de recherche (desktop) -->
      <div style="flex-shrink:0; margin-left:16px; display:flex; align-items:center; gap:12px;">
        <a href="/admin/login.php"
          style="font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; text-decoration:none; color:#2563eb; border:1px solid #2563eb; padding:4px 10px; border-radius:999px;">
          Admin
        </a>

        <form method="get" action="index.php" style="display:flex; align-items:center; gap:6px;">
          <input type="hidden" name="page" value="home">
          <input type="text" name="q" placeholder="Rechercher..."
            value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES, 'UTF-8') : ''; ?>"
            style="font-size:12px; padding:4px 8px; border:1px solid #ddd; border-radius:999px; outline:none; width:150px;">
          <button type="submit" aria-label="Rechercher des articles"
            style="border:none; background:none; padding:0; cursor:pointer;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#444" stroke-width="1.8"
              stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="7" />
              <line x1="16.5" y1="16.5" x2="22" y2="22" />
            </svg>
          </button>
        </form>
      </div>

    </div>
  </div>

  <!-- Bandeau LIVE -->
  <div style="background:#c0392b; padding:7px 0;">
    <div style="max-width:1100px; margin:0 auto; padding:0 20px; display:flex; align-items:center; gap:14px;">
      <span
        style="background:#fff; color:#c0392b; font-size:10px; font-weight:700; letter-spacing:1.2px; padding:2px 7px;">LIVE</span>
      <span style="font-size:12px; font-weight:500; color:#fff;">URGENT : Rapports de nouvelles tensions diplomatiques —
        vérification en cours.</span>
    </div>
  </div>

</header>

<style>
  /* Responsive pour le header custom sans casser le reste du site */
  @media (max-width: 768px) {
    header .header-toggle {
      display: block !important;
    }

    header .header-nav {
      position: absolute;
      top: 56px;
      left: 0;
      right: 0;
      background: #ffffff;
      border-bottom: 1px solid #e5e5e5;
      flex-direction: column;
      align-items: flex-start;
      padding: 8px 20px;
      gap: 4px;
      display: none;
    }

    header .header-nav a {
      height: auto !important;
      padding: 6px 0 !important;
      border-bottom: none !important;
    }

    header .header-nav.is-open {
      display: flex !important;
    }

    /* Barre de recherche : pleine largeur sous le logo en mobile */
    header form[method="get"][action="index.php"] {
      position: absolute;
      right: 20px;
      top: 10px;
      width: 55%;
    }

    header form[method="get"][action="index.php"] input[type="text"] {
      width: 100% !important;
    }
  }
</style>

<script>
  (function () {
    const toggle = document.querySelector('header .header-toggle');
    const nav = document.querySelector('header .header-nav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
      nav.classList.toggle('is-open');
    });
  })();
</script>