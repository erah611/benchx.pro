<?php
if (!isset($siteConfig)) {
    require_once __DIR__ . '/config.php';
}
$currentPage = $currentPage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($siteConfig['description']) ?>">
    <title><?= htmlspecialchars($siteConfig['name']) ?> — Direct Prime Vendor Placement</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <!-- Floating Glass Navigation Header -->
    <header class="site-header" id="site-header">
        <nav class="navbar-pill" aria-label="Primary Navigation">
            <!-- Brand Logo (PNG) -->
            <a href="index.php" class="brand-logo" aria-label="BENCHX Home">
                <img src="<?= htmlspecialchars($siteConfig['logo']) ?>"
                    alt="<?= htmlspecialchars($siteConfig['logoAlt']) ?>" class="brand-logo-img" width="124" height="62"
                    decoding="async">
            </a>

            <!-- Desktop Navigation Links -->
            <!-- Desktop Navigation Links -->
            <ul class="nav-links" role="menubar">
                <?php foreach ($navItems as $item):
                    $isCurrent = ($currentPage === $item['key']);
                ?>
                <li role="none">
                    <a href="<?= htmlspecialchars($item['href']) ?>"
                        class="nav-link <?= $isCurrent ? 'is-active-pill' : '' ?>" role="menuitem"
                        <?php if (!empty($item['target'])): ?> target="<?= htmlspecialchars($item['target']) ?>"
                        rel="noopener noreferrer" <?php endif; ?> <?php if (!empty($item['modal'])): ?>
                        data-open-modal="<?= htmlspecialchars($item['modal']) ?>" <?php endif; ?>>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <!-- Right Action Buttons -->
            <div class="nav-actions">
                <button type="button" class="btn btn-crimson btn-sm" data-open-modal="get-started">
                    <span>Get Started</span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <button type="button" class="btn btn-glass-neutral btn-sm hide-mobile" data-open-modal="consult">
                    Consult
                </button>

                <!-- Mobile Menu Toggle -->
                <button type="button" class="mobile-toggle" id="mobile-toggle" aria-expanded="false"
                    aria-controls="mobile-drawer" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>

        <!-- Mobile Slide-Down Drawer -->
        <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
            <ul class="mobile-nav-list">
                <?php foreach ($navItems as $item):
                    $isCurrent = ($currentPage === $item['key']);
                ?>
                <li>
                    <a href="<?= htmlspecialchars($item['href']) ?>"
                        class="mobile-nav-link <?= $isCurrent ? 'is-active' : '' ?>"
                        <?php if (!empty($item['target'])): ?> target="<?= htmlspecialchars($item['target']) ?>"
                        rel="noopener noreferrer" <?php endif; ?> <?php if (!empty($item['modal'])): ?>
                        data-open-modal="<?= htmlspecialchars($item['modal']) ?>" <?php endif; ?>>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="mobile-drawer-cta">
                <button type="button" class="btn btn-crimson w-full" data-open-modal="get-started">Get Started
                    &rarr;</button>
                <button type="button" class="btn btn-glass-neutral w-full" data-open-modal="consult">Consult With
                    Us</button>
            </div>
        </div>
    </header>