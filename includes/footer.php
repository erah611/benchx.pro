<!-- Clean Minimalist Footer -->
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <a href="index.php" class="footer-logo-link" aria-label="BENCHX Home">
                <img src="<?= htmlspecialchars($siteConfig['logo']) ?>"
                    alt="<?= htmlspecialchars($siteConfig['logoAlt']) ?>" class="footer-logo-img" width="96" height="48"
                    loading="lazy" decoding="async">
            </a>
            <span class="footer-sep">&bull;</span>
            <span class="footer-copy">&copy; <?= htmlspecialchars($siteConfig['year']) ?> BenchX Marketing Agency. All
                rights reserved.</span>
        </div>
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="employer.php">Employer's Gain</a>
            <a href="jobseekers.php">Job Seeker's Gain</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact Us</a>
            <a href="<?= htmlspecialchars($siteConfig['webmailUrl']) ?>" target="_blank"
                rel="noopener noreferrer">Webmail</a>
        </div>
    </div>
</footer>

<!-- Interactive Frontend Action Modal (Pure Frontend Demonstration) -->
<div class="modal-backdrop" id="action-modal" aria-hidden="true" role="dialog" aria-modal="true"
    aria-labelledby="modal-title">
    <div class="modal-glass-card">
        <button type="button" class="modal-close-btn" id="modal-close-btn" aria-label="Close modal">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path d="M4.5 4.5L13.5 13.5M13.5 4.5L4.5 13.5" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" />
            </svg>
        </button>

        <div class="modal-badge" id="modal-badge">DIRECT PRIME VENDOR ACCESS</div>
        <h3 class="modal-title" id="modal-title">Connect Directly With Prime Vendors</h3>
        <p class="modal-desc" id="modal-desc">
            Submit your details below for a frontend demonstration of our direct placement workflow.
        </p>

        <!-- Interactive Frontend Form Demo -->
        <form class="modal-form" id="frontend-demo-form" novalidate>
            <div class="form-row">
                <label class="form-label" for="demo-role">I am inquiring as</label>
                <select class="form-control" id="demo-role" name="role">
                    <option value="employer">Employer (Bench Candidates)</option>
                    <option value="job-seeker">Job Seeker (On Bench)</option>
                    <option value="vendor">Prime Vendor / Buyer</option>
                </select>
            </div>

            <div class="form-grid-2">
                <div class="form-row">
                    <label class="form-label" for="demo-name">Full Name</label>
                    <input type="text" class="form-control" id="demo-name" placeholder="Alex Morgan" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="demo-email">Work Email</label>
                    <input type="email" class="form-control" id="demo-email" placeholder="alex@company.com" required>
                </div>
            </div>

            <div class="form-row">
                <label class="form-label" for="demo-skill">Primary Tech Stack / Requirement</label>
                <input type="text" class="form-control" id="demo-skill"
                    placeholder="e.g., Java Full Stack, Cloud DevOps, SAP, Data Engineering">
            </div>

            <div class="form-row" id="bench-report-upload-row" hidden>
                <label class="form-label" id="demo-upload-label" for="demo-bench-file">Attach Document (Frontend
                    Preview)</label>
                <input type="file" class="form-control form-control-file" id="demo-bench-file"
                    accept=".pdf,.doc,.docx,.csv,.xlsx,.xls">
                <small class="form-hint" id="demo-file-status"></small>
            </div>

            <div class="modal-form-actions">
                <button type="submit" class="btn btn-crimson w-full">
                    <span>Request Direct Match</span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </form>

        <!-- Frontend Confirmation State -->
        <div class="modal-success-state" id="modal-success-state" hidden>
            <div class="success-icon-circle">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M5 13L9 17L19 7" stroke="#E5243B" stroke-width="2.4" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <h4>Preview Request Logged</h4>
            <p>Thank you! In production, our 40K+ daily inbound matching engine routes your profile straight to verified
                Prime Vendors with zero middle layers.</p>
            <button type="button" class="btn btn-glass-neutral" id="modal-reset-btn">Back to Website</button>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>

</html>