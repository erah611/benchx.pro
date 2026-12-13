<?php
$currentPage = 'about';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <!-- ABOUT US HERO & CORE SECTIONS -->
    <section class="hero-section employer-hero-section" id="about-hero">
        <?php include __DIR__ . '/includes/hero-visuals.php'; ?>

        <div class="container hero-container">
            <!-- Top Eyebrow Pill -->
            <div class="eyebrow-pill reveal-up">
                <svg class="sparkle-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M8 1L9.6 6.4L15 8L9.6 9.6L8 15L6.4 9.6L1 8L6.4 6.4L8 1Z" fill="#E5243B" />
                </svg>
                <span><?= htmlspecialchars($aboutData['eyebrow']) ?></span>
            </div>

            <!-- Main Display Headline -->
            <h1 class="hero-title reveal-up" style="--reveal-delay: 0.08s;">
                Our Services, <span class="headline-pill-outline text-crimson">Guaranteed</span>
            </h1>

            <!-- Introductory Positioning Statement -->
            <p class="hero-subtitle employer-intro-copy reveal-up" style="--reveal-delay: 0.16s;">
                <?= htmlspecialchars($aboutData['intro']) ?>
            </p>

            <!-- Three-Column Triad Cards (Dark Charcoal / Frosted White / Rich Crimson) -->
            <div class="about-triad-grid">
                <?php foreach ($aboutData['cards'] as $idx => $card):
                    $themeClass = 'path-card-' . $card['theme'];
                    $pillClass  = 'step-pill-' . $card['theme'];
                ?>
                <article class="path-card <?= htmlspecialchars($themeClass) ?> about-triad-card reveal-up"
                    style="--reveal-delay: <?= 0.22 + ($idx * 0.08) ?>s;">
                    <?php if ($card['theme'] === 'crimson'): ?>
                    <div class="card-glass-sheen"></div>
                    <?php else: ?>
                    <div class="card-top-accent-bar"></div>
                    <?php endif; ?>

                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill <?= htmlspecialchars($pillClass) ?>">
                                <?= htmlspecialchars($card['step']) ?>
                            </span>
                        </div>
                        <p class="about-card-body">
                            <?= htmlspecialchars($card['text']) ?>
                        </p>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <!-- Bottom Bench Report CTA Bar -->
            <div class="bench-cta-bar reveal-up" style="--reveal-delay: 0.44s;">
                <p class="bench-cta-text">
                    <?= htmlspecialchars($aboutData['ctaText']) ?>
                    <span class="bench-cta-email">
                        Email, reach us at <a href="mailto:<?= htmlspecialchars($siteConfig['contactEmail']) ?>"
                            class="text-crimson"><?= htmlspecialchars($siteConfig['contactEmail']) ?></a>
                    </span>
                </p>

                <div class="bench-cta-actions">
                    <button type="button" class="btn btn-crimson btn-cta-lg" data-open-modal="bench-report">
                        <span>Send Bench Report</span>
                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>