<?php
$currentPage = 'contact';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

$localHqPath = __DIR__ . '/' . ($contactData['hqImageLocal'] ?? '');$hqImageSrc = (!empty($contactData['hqImageLocal']) && file_exists($localHqPath))
    ? $contactData['hqImageLocal']
    : $contactData['hqImageUrl'];
?>

<main id="main-content">
    <!-- CONTACT US HERO & FORM SECTION -->
    <section class="hero-section employer-hero-section" id="contact-hero">
        <?php include __DIR__ . '/includes/hero-visuals.php'; ?>

        <div class="container hero-container">
            <!-- Top Eyebrow Pill -->
            <div class="eyebrow-pill reveal-up">
                <svg class="sparkle-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M8 1L9.6 6.4L15 8L9.6 9.6L8 15L6.4 9.6L1 8L6.4 6.4L8 1Z" fill="#E5243B" />
                </svg>
                <span><?= htmlspecialchars($contactData['eyebrow']) ?></span>
            </div>

            <!-- Main Display Headline -->
            <h1 class="hero-title contact-hero-title reveal-up" style="--reveal-delay: 0.08s;">
                Get in Touch, <span class="headline-pill-outline text-crimson">Directly</span>
            </h1>

            <!-- Two-Column Direct Contact & HQ Address Cards -->
            <div class="dual-cards-grid contact-info-grid">
                <!-- Left Card: Direct Phone, Email & Welcome Copy -->
                <article class="path-card path-card-light contact-info-card reveal-up" style="--reveal-delay: 0.16s;">
                    <div class="card-top-accent-bar"></div>
                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill step-pill-light">01 / DIRECT CONTACT</span>
                        </div>

                        <ul class="contact-detail-list">
                            <li>
                                <span class="contact-icon-badge" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"
                                            stroke="#E5243B" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <a href="tel:<?= htmlspecialchars(preg_replace('/[^+\d]/', '', $contactData['phone'])) ?>"
                                    class="contact-link-strong">
                                    <?= htmlspecialchars($contactData['phone']) ?>
                                </a>
                            </li>
                            <li>
                                <span class="contact-icon-badge" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                                        <rect x="2" y="4" width="20" height="16" rx="3" stroke="#E5243B"
                                            stroke-width="2" />
                                        <path d="M22 7L13.03 12.7a1.94 1.94 0 0 1-2.06 0L2 7" stroke="#E5243B"
                                            stroke-width="2" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <a href="mailto:<?= htmlspecialchars($siteConfig['contactEmail']) ?>"
                                    class="contact-link-strong">
                                    <?= htmlspecialchars($siteConfig['contactEmail']) ?>
                                </a>
                            </li>
                        </ul>

                        <p class="contact-welcome-text">
                            <?= htmlspecialchars($contactData['welcome']) ?>
                        </p>
                    </div>
                </article>

                <!-- Right Card: Our HQ Address & Campus Photo -->
                <article class="path-card path-card-light contact-info-card reveal-up" style="--reveal-delay: 0.24s;">
                    <div class="card-top-accent-bar"></div>
                    <div>
                        <div class="card-header-meta">
                            <span class="step-pill step-pill-light">02 / OUR HQ ADDRESS</span>
                        </div>

                        <div class="hq-layout">
                            <div class="hq-address-block">
                                <span class="contact-icon-badge" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" stroke="#E5243B"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <circle cx="12" cy="10" r="3" stroke="#E5243B" stroke-width="2" />
                                    </svg>
                                </span>
                                <address class="hq-address-text">
                                    <?php foreach ($contactData['addressLines'] as$line): ?>
                                    <span><?= htmlspecialchars($line) ?></span>
                                    <?php endforeach; ?>
                                </address>
                            </div>

                            <div class="hq-photo-wrap">
                                <img src="<?= htmlspecialchars($hqImageSrc) ?>"
                                    onerror="this.onerror=null;this.src='<?= htmlspecialchars($contactData['hqImageFallback']) ?>';"
                                    alt="BenchX Headquarters at 100 Overlook Center, Princeton, NJ" class="hq-photo-img"
                                    width="320" height="200" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Wide Frosted Glass Contact Form Card -->
            <div class="contact-form-card reveal-up" style="--reveal-delay: 0.32s;">
                <div class="card-top-accent-bar"></div>

                <form class="contact-page-form" id="contact-page-form" novalidate>
                    <div class="form-grid-2 contact-form-row">
                        <div class="form-group">
                            <label class="contact-field-label" for="contact-firstname">FIRSTNAME</label>
                            <input type="text" class="form-control contact-input" id="contact-firstname"
                                name="firstname" placeholder="Please enter your first name" required>
                        </div>
                        <div class="form-group">
                            <label class="contact-field-label" for="contact-lastname">LASTNAME</label>
                            <input type="text" class="form-control contact-input" id="contact-lastname" name="lastname"
                                placeholder="Please enter your last name" required>
                        </div>
                    </div>

                    <div class="form-group contact-form-row">
                        <label class="contact-field-label" for="contact-email">EMAIL</label>
                        <input type="email" class="form-control contact-input" id="contact-email" name="email"
                            placeholder="Please enter your email address" required>
                    </div>

                    <div class="form-group contact-form-row">
                        <label class="contact-field-label" for="contact-subject">SUBJECT</label>
                        <input type="text" class="form-control contact-input" id="contact-subject" name="subject"
                            placeholder="Enter the subject message" required>
                    </div>

                    <div class="form-group contact-form-row">
                        <label class="contact-field-label" for="contact-message">MESSAGE</label>
                        <textarea class="form-control contact-input contact-textarea" id="contact-message"
                            name="message" rows="5" placeholder="Your message" required></textarea>
                    </div>

                    <p class="contact-form-error" id="contact-form-error" role="alert" hidden>
                        Please fill in your name, a valid email address, subject, and message before sending.
                    </p>

                    <div class="contact-form-actions">
                        <button type="submit" class="btn btn-crimson btn-cta-lg">
                            <span>Send</span>
                            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Frontend Submission Confirmation State -->
                <div class="contact-success-panel" id="contact-page-success" hidden>
                    <div class="success-icon-circle">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M5 13L9 17L19 7" stroke="#E5243B" stroke-width="2.4" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3>Message Ready for Direct Routing</h3>
                    <p>
                        Thank you, <strong id="contact-confirm-name">Partner</strong>! Your inquiry has been routed for
                        our Princeton, NJ placement team (<a
                            href="mailto:<?= htmlspecialchars($siteConfig['contactEmail']) ?>"
                            class="text-crimson"><?= htmlspecialchars($siteConfig['contactEmail']) ?></a>).
                    </p>
                    <button type="button" class="btn btn-glass-neutral" id="contact-reset-btn">Send Another
                        Message</button>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>