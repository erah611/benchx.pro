<?php
$currentPage = 'employer';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <!-- EMPLOYER'S GAIN HERO & CORE SECTIONS -->
    <section class="hero-section employer-hero-section" id="employer-hero">
        <?php include __DIR__ . '/includes/hero-visuals.php'; ?>

        <div class="container hero-container">
            <!-- Top Eyebrow Pill -->
            <div class="eyebrow-pill reveal-up">
                <svg class="sparkle-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M8 1L9.6 6.4L15 8L9.6 9.6L8 15L6.4 9.6L1 8L6.4 6.4L8 1Z" fill="#E5243B" />
                </svg>
                <span><?= htmlspecialchars($employerData['eyebrow']) ?></span>
            </div>

            <!-- Main Display Headline -->
            <h1 class="hero-title reveal-up" style="--reveal-delay: 0.08s;">
                Our Services, <span class="headline-pill-outline text-crimson">Guaranteed</span>
            </h1>

            <!-- Introductory Positioning Statement -->
            <p class="hero-subtitle employer-intro-copy reveal-up" style="--reveal-delay: 0.16s;">
                <?= htmlspecialchars($employerData['intro']) ?>
            </p>

            <!-- Wide Glassmorphic Split Guarantee Banner -->
            <div class="guarantee-split-card reveal-up" style="--reveal-delay: 0.22s;">
                <div class="guarantee-left">
                    <div class="guarantee-sparkle" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z" fill="#E53E54"
                                fill-opacity="0.45" />
                        </svg>
                    </div>
                    <h2 class="guarantee-heading">
                        With the <span class="text-crimson">2 Pay Only After Placement Models</span>, We Guarantee
                        Results!
                    </h2>
                </div>

                <div class="guarantee-divider" aria-hidden="true"></div>

                <div class="guarantee-right">
                    <div class="guarantee-check-badge" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 16 16" fill="none">
                            <path d="M3.5 8.5L6.5 11.5L12.5 5" stroke="#E5243B" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="guarantee-copy">
                        <p>
                            We believe that our Result-based Pricing Model, combined with our Consultative Approach,
                            solidly differentiates us from the typical RPO's who carry heavy retainer fees &amp; monthly
                            overhead costs on you without any guarantee on placement results.
                        </p>
                        <p class="guarantee-highlight">
                            At Bench X, you got nothing to lose, except gains!
                        </p>
                    </div>
                </div>
            </div>

            <!-- Two-Column Feature Cards (Expectations & Expanded Advantages) -->
            <div class="dual-cards-grid employer-cards-grid">
                <!-- Left White Glass Card: What you can expect from us -->
                <article class="path-card path-card-light employer-list-card reveal-up" style="--reveal-delay: 0.28s;">
                    <div class="card-top-accent-bar"></div>
                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill step-pill-light step-pill-icon">
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <rect x="2" y="2.5" width="12" height="8.5" rx="1.5" stroke="#E5243B"
                                        stroke-width="1.4" />
                                    <path d="M5.5 13.5H10.5M8 11V13.5" stroke="#E5243B" stroke-width="1.4"
                                        stroke-linecap="round" />
                                </svg>
                                <span>01 / EXPECTATIONS</span>
                            </span>
                        </div>
                        <h3 class="path-card-title">What you can expect from us:</h3>

                        <ul class="check-feature-list check-list-light">
                            <?php foreach ($employerData['expectations'] as $item): ?>
                            <li>
                                <span class="check-circle check-circle-coral" aria-hidden="true">
                                    <svg width="11" height="11" viewBox="0 0 16 16" fill="none">
                                        <path d="M3.5 8.5L6.5 11.5L12.5 5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span><?= htmlspecialchars($item) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>

                <!-- Right Crimson Gradient Card: And more... -->
                <article class="path-card path-card-crimson employer-list-card reveal-up"
                    style="--reveal-delay: 0.34s;">
                    <div class="card-glass-sheen"></div>
                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill step-pill-crimson step-pill-icon">
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path
                                        d="M10.5 2.5C12.5 2.5 13.5 3.5 13.5 5.5C13.5 8 10 11 7.5 11.8L4.2 8.5C5 6 8 2.5 10.5 2.5Z"
                                        stroke="#FFFFFF" stroke-width="1.35" stroke-linejoin="round" />
                                    <path d="M3 13L5 11" stroke="#FFFFFF" stroke-width="1.4" stroke-linecap="round" />
                                </svg>
                                <span>02 / EXPANDED ADVANTAGES</span>
                            </span>
                        </div>
                        <h3 class="path-card-title">And more...</h3>

                        <ul class="check-feature-list check-list-crimson">
                            <?php foreach ($employerData['andMore'] as $item): ?>
                            <li>
                                <span class="check-circle check-circle-white" aria-hidden="true">
                                    <svg width="11" height="11" viewBox="0 0 16 16" fill="none">
                                        <path d="M3.5 8.5L6.5 11.5L12.5 5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span><?= htmlspecialchars($item) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            </div>

            <!-- Bottom Bench Report CTA Bar -->
            <div class="bench-cta-bar reveal-up" style="--reveal-delay: 0.4s;">
                <p class="bench-cta-text">
                    Send us a copy of your bench report and let us handle the project assignment of your candidates at
                    no upfront cost.
                    <span class="bench-cta-email">
                        Email: <a href="mailto:<?= htmlspecialchars($siteConfig['contactEmail']) ?>"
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