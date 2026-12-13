<?php
$currentPage = 'home';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <!-- HERO SECTION -->
    <section class="hero-section" id="hero">
        <?php include __DIR__ . '/includes/hero-visuals.php'; ?>

        <div class="container hero-container">
            <!-- Top Eyebrow Pill -->
            <div class="eyebrow-pill reveal-up">
                <svg class="sparkle-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M8 1L9.6 6.4L15 8L9.6 9.6L8 15L6.4 9.6L1 8L6.4 6.4L8 1Z" fill="#E5243B" />
                </svg>
                <span><?= htmlspecialchars($siteConfig['tagline']) ?></span>
            </div>

            <!-- Main Display Headline -->
            <h1 class="hero-title reveal-up" style="--reveal-delay: 0.08s;">
                Tired of being on bench?<br>
                Bench affecting your <span class="headline-pill-outline">cashflow?</span>
            </h1>

            <!-- Hero Subtitle -->
            <p class="hero-subtitle reveal-up" style="--reveal-delay: 0.16s;">
                Connect directly with Prime Vendors. Secure projects without multiple layers.
            </p>

            <!-- Dual Path Cards (Job Seekers & Employers) -->
            <div class="dual-cards-grid" id="dual-path">
                <!-- Card 01: For Job Seekers -->
                <article class="path-card path-card-light reveal-up" style="--reveal-delay: 0.22s;">
                    <div class="card-top-accent-bar"></div>
                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill step-pill-light">01 / FOR JOB SEEKERS</span>
                        </div>
                        <h2 class="path-card-title">Tired of being on bench?</h2>
                        <p class="path-card-desc">
                            Let us place you on projects by connecting you and your employer directly with Prime
                            Vendors. Zero layers, higher rates.
                        </p>
                    </div>
                    <div class="path-card-footer">
                        <button type="button" class="btn btn-card-white" data-open-modal="job-seeker">
                            <span>Find a Project</span>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor"
                                    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <span class="status-pill status-pill-light">Direct Placement</span>
                    </div>
                </article>

                <!-- Card 02: For Employers -->
                <article class="path-card path-card-crimson reveal-up" style="--reveal-delay: 0.3s;">
                    <div class="card-glass-sheen"></div>
                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill step-pill-crimson">02 / FOR EMPLOYERS</span>
                        </div>
                        <h2 class="path-card-title">Bench affecting your cashflow?</h2>
                        <p class="path-card-desc">
                            Deploy your benched candidates directly with Prime Vendors. You pay only after placement
                            &mdash; zero risk, full results.
                        </p>
                    </div>
                    <div class="path-card-footer">
                        <button type="button" class="btn btn-card-frosted" data-open-modal="employer">
                            <span>Deploy Candidates</span>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor"
                                    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <span class="status-pill status-pill-crimson">Pay After Placement</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- METRICS / TRUST STRIP -->
    <section class="metrics-strip" aria-label="Key Performance Highlights">
        <div class="container">
            <ul class="metrics-list">
                <?php foreach ($metricsStrip as $index =>$metric): ?>
                <li class="metric-item"><?= htmlspecialchars($metric) ?></li>
                <?php if ($index < count($metricsStrip) - 1): ?>
                <li class="metric-dot" aria-hidden="true">&bull;</li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- THREE-COLUMN VALUE PROPOSITION SECTION -->
    <section class="pillars-section" id="value-pillars">
        <div class="container">
            <div class="pillars-grid">
                <?php foreach ($valuePillars as $idx =>$pillar): ?>
                <article class="pillar-card reveal-up" style="--reveal-delay: <?= 0.1 * ($idx + 1) ?>s;">
                    <div class="pillar-card-top">
                        <span class="step-pill step-pill-light"><?= htmlspecialchars($pillar['step']) ?></span>

                        <!-- Custom Coral Duotone SVG Icons -->
                        <div class="pillar-icon-wrap" aria-hidden="true">
                            <?php if ($pillar['icon'] === 'monitor'): ?>
                            <svg width="42" height="42" viewBox="0 0 44 44" fill="none">
                                <rect x="6" y="7" width="32" height="23" rx="4" fill="url(#coralGrad1)"
                                    fill-opacity="0.22" stroke="#E53E54" stroke-width="1.6" />
                                <rect x="10" y="11" width="24" height="15" rx="2" fill="url(#coralGrad1)"
                                    fill-opacity="0.35" />
                                <path d="M18 30L16 36H28L26 30" stroke="#E53E54" stroke-width="1.6"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13 36H31" stroke="#E53E54" stroke-width="1.8" stroke-linecap="round" />
                                <defs>
                                    <linearGradient id="coralGrad1" x1="6" y1="7" x2="38" y2="36"
                                        gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#FF7A8A" />
                                        <stop offset="1" stop-color="#D9233B" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <?php elseif ($pillar['icon'] === 'network'): ?>
                            <svg width="42" height="42" viewBox="0 0 44 44" fill="none">
                                <path d="M22 22L12 12M22 22L32 13M22 22L13 32M22 22L31 31" stroke="#E53E54"
                                    stroke-width="1.6" stroke-linecap="round" />
                                <circle cx="22" cy="22" r="5" fill="url(#coralGrad2)" stroke="#E53E54"
                                    stroke-width="1.5" />
                                <circle cx="11" cy="11" r="3.5" fill="#FFD6DC" stroke="#E53E54" stroke-width="1.5" />
                                <circle cx="33" cy="12" r="3.5" fill="#FFD6DC" stroke="#E53E54" stroke-width="1.5" />
                                <circle cx="12" cy="33" r="3.5" fill="#FFD6DC" stroke="#E53E54" stroke-width="1.5" />
                                <circle cx="32" cy="32" r="3.5" fill="#FFD6DC" stroke="#E53E54" stroke-width="1.5" />
                                <defs>
                                    <linearGradient id="coralGrad2" x1="17" y1="17" x2="27" y2="27"
                                        gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#FF7A8A" />
                                        <stop offset="1" stop-color="#D9233B" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <?php else: ?>
                            <svg width="42" height="42" viewBox="0 0 44 44" fill="none">
                                <path
                                    d="M27.5 8.5C32.5 8.5 35.5 11.5 35.5 16.5C35.5 23 27 30.5 21 32.5L11.5 23C13.5 17 21 8.5 27.5 8.5Z"
                                    fill="url(#coralGrad3)" fill-opacity="0.3" stroke="#E53E54" stroke-width="1.6"
                                    stroke-linejoin="round" />
                                <circle cx="26.5" cy="17.5" r="2.8" fill="#FFFFFF" stroke="#E53E54"
                                    stroke-width="1.5" />
                                <path d="M11.5 23L7.5 25L10.5 29.5L15 26.5" stroke="#E53E54" stroke-width="1.5"
                                    stroke-linejoin="round" />
                                <path d="M21 32.5L19 36.5L14.5 33.5L17.5 29" stroke="#E53E54" stroke-width="1.5"
                                    stroke-linejoin="round" />
                                <path d="M8 36L12.5 31.5" stroke="#E53E54" stroke-width="1.7" stroke-linecap="round" />
                                <defs>
                                    <linearGradient id="coralGrad3" x1="11" y1="8" x2="35" y2="33"
                                        gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#FF7A8A" />
                                        <stop offset="1" stop-color="#D9233B" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h3 class="pillar-card-title"><?= htmlspecialchars($pillar['title']) ?></h3>
                    <p class="pillar-card-desc"><?= htmlspecialchars($pillar['description']) ?></p>

                    <button type="button" class="pillar-link"
                        data-open-modal="<?= htmlspecialchars($pillar['modalType']) ?>">
                        <span><?= htmlspecialchars($pillar['linkText']) ?></span>
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>