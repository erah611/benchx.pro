/**
 * BENCHX — Vanilla JS Navigation, Scroll Reveals, Contact Form & Modal Controller
 */
document.addEventListener('DOMContentLoaded', () => {
    initHeaderBehavior();
    initScrollReveals();
    initInteractiveModal();
    initContactPageForm();
});

/**
 * Sticky header scroll elevation & mobile hamburger drawer toggle
 */
function initHeaderBehavior() {
    const header = document.getElementById('site-header');
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');

    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('is-scrolled', window.scrollY > 24);
        }, { passive: true });
    }

    if (!mobileToggle || !mobileDrawer) return;

    function setDrawerState(open) {
        mobileToggle.setAttribute('aria-expanded', String(open));
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        mobileDrawer.classList.toggle('is-open', open);
    }

    // Event delegation ensures clicks on button or inner <span> bars always trigger
    document.addEventListener('click', (e) => {
        const toggleBtn = e.target.closest('#mobile-toggle');
        if (toggleBtn) {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = mobileDrawer.classList.contains('is-open');
            setDrawerState(!isOpen);
            return;
        }

        // Close drawer when any link or action button inside it is clicked
        if (e.target.closest('#mobile-drawer a, #mobile-drawer button')) {
            setDrawerState(false);
            return;
        }

        // Close drawer when tapping outside the header
        if (mobileDrawer.classList.contains('is-open') && !e.target.closest('#site-header')) {
            setDrawerState(false);
        }
    });

    // Close drawer with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
            setDrawerState(false);
        }
    });

    // Reset drawer if screen resizes back to desktop width
    window.addEventListener('resize', () => {
        if (window.innerWidth > 1024 && mobileDrawer.classList.contains('is-open')) {
            setDrawerState(false);
        }
    }, { passive: true });
}

/**
 * IntersectionObserver for staggered card and headline entrance reveals
 */
function initScrollReveals() {
    const revealEls = document.querySelectorAll('.reveal-up');
    if (!('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -30px 0px'
    });

    revealEls.forEach((el) => observer.observe(el));
}

/**
 * Frontend-only modal interaction for CTAs & forms
 */
function initInteractiveModal() {
    const modal = document.getElementById('action-modal');
    const closeBtn = document.getElementById('modal-close-btn');
    const triggers = document.querySelectorAll('[data-open-modal]');
    const modalBadge = document.getElementById('modal-badge');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');
    const roleSelect = document.getElementById('demo-role');
    const uploadRow = document.getElementById('bench-report-upload-row');
    const uploadLabel = document.getElementById('demo-upload-label');
    const benchFileInput = document.getElementById('demo-bench-file');
    const fileStatus = document.getElementById('demo-file-status');
    const demoForm = document.getElementById('frontend-demo-form');
    const successState = document.getElementById('modal-success-state');
    const resetBtn = document.getElementById('modal-reset-btn');

    if (!modal) return;

    const modalPresets = {
        'get-started': {
            badge: 'DIRECT PRIME VENDOR ACCESS',
            title: 'Get Started With BenchX',
            desc: 'Connect directly with Prime Vendors and Buyers—zero middle layers, higher bill rates, and pay only after placement.',
            role: 'employer',
            uploadLabel: ''
        },
        'consult': {
            badge: 'FREE STRATEGY CONSULTATION',
            title: 'Book a Direct Placement Consult',
            desc: 'Speak with our placement specialists about eliminating bench overhead or fast-tracking your next project.',
            role: 'employer',
            uploadLabel: ''
        },
        'job-seeker': {
            badge: '01 / FOR JOB SEEKERS',
            title: 'Find Your Next Prime Vendor Project',
            desc: 'Skip multi-layer vendor chains. Share your core tech stack or resume to match with direct Prime Vendor interviews.',
            role: 'job-seeker',
            uploadLabel: 'Attach Your Resume (PDF / DOCX — Frontend Preview)'
        },
        'send-resume': {
            badge: 'ZERO LAYERS • DIRECT ASSIGNMENT',
            title: 'Send Your Resume',
            desc: 'Attach a copy of your resume (or email hello@benchx.pro) so we can connect your employer directly with Prime Vendors.',
            role: 'job-seeker',
            uploadLabel: 'Attach Your Resume (PDF / DOCX — Frontend Preview)'
        },
        'employer': {
            badge: '02 / FOR EMPLOYERS',
            title: 'Deploy Your Benched Candidates',
            desc: 'Turn bench overhead into predictable cashflow. Pay only after successful candidate placement.',
            role: 'employer',
            uploadLabel: 'Attach Bench Report (CSV / XLSX / PDF — Frontend Preview)'
        },
        'bench-report': {
            badge: 'ZERO UPFRONT COST • DIRECT ASSIGNMENT',
            title: 'Send Your Bench Report',
            desc: 'Share your available consultants or attach your bench list (or email directly to hello@benchx.pro) for immediate Prime Vendor marketing.',
            role: 'employer',
            uploadLabel: 'Attach Bench Report (CSV / XLSX / PDF — Frontend Preview)'
        },
        'about': {
            badge: '01 / WHO WE ARE',
            title: 'Direct Prime Vendor Marketing Agency',
            desc: 'Unlike traditional RPOs, BenchX operates strictly on a Pay Only After Placement model with transparent reporting.',
            role: 'employer',
            uploadLabel: ''
        },
        'approach': {
            badge: '02 / WHAT WE DO',
            title: 'Zero Middle Layers, Higher Rates',
            desc: 'We align interviews directly with Prime Vendors—preventing rate dilution and immigration documentation bottlenecks.',
            role: 'job-seeker',
            uploadLabel: ''
        },
        'engine': {
            badge: '03 / HOW WE DO IT',
            title: '40K+ Daily Inbound Opportunity Engine',
            desc: 'Our custom inbound pipelines process over 40,000 daily emails and hundreds of inbound vendor calls to fast-track placements.',
            role: 'employer',
            uploadLabel: ''
        }
    };

    function openModal(presetKey) {
        const preset = modalPresets[presetKey] || modalPresets['get-started'];
        modalBadge.textContent = preset.badge;
        modalTitle.textContent = preset.title;
        modalDesc.textContent = preset.desc;

        if (roleSelect && preset.role) {
            roleSelect.value = preset.role;
        }
        if (uploadRow) {
            const hasUpload = Boolean(preset.uploadLabel);
            uploadRow.hidden = !hasUpload;
            if (hasUpload && uploadLabel) {
                uploadLabel.textContent = preset.uploadLabel;
            }
        }
        if (fileStatus) {
            fileStatus.textContent = '';
        }

        demoForm.hidden = false;
        successState.hidden = true;
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    triggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const key = btn.getAttribute('data-open-modal');
            openModal(key);
        });
    });

    if (benchFileInput && fileStatus) {
        benchFileInput.addEventListener('change', () => {
            const file = benchFileInput.files && benchFileInput.files[0];
            fileStatus.textContent = file ? `Selected file: ${file.name}` : '';
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-visible')) {
            closeModal();
        }
    });

    if (demoForm) {
        demoForm.addEventListener('submit', (e) => {
            e.preventDefault();
            demoForm.hidden = true;
            successState.hidden = false;
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            demoForm.reset();
            if (fileStatus) {
                fileStatus.textContent = '';
            }
            closeModal();
        });
    }
}

/**
 * Frontend-only validation & interactive confirmation for contact.php
 */
function initContactPageForm() {
    const form = document.getElementById('contact-page-form');
    const successPanel = document.getElementById('contact-page-success');
    const errorMsg = document.getElementById('contact-form-error');
    const confirmName = document.getElementById('contact-confirm-name');
    const resetBtn = document.getElementById('contact-reset-btn');

    if (!form || !successPanel) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const firstName = document.getElementById('contact-firstname').value.trim();
        const lastName = document.getElementById('contact-lastname').value.trim();
        const email = document.getElementById('contact-email').value.trim();
        const subject = document.getElementById('contact-subject').value.trim();
        const message = document.getElementById('contact-message').value.trim();

        const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (!firstName || !lastName || !isEmailValid || !subject || !message) {
            if (errorMsg) errorMsg.hidden = false;
            return;
        }

        if (errorMsg) errorMsg.hidden = true;
        if (confirmName) confirmName.textContent = `${firstName} ${lastName}`;

        form.hidden = true;
        successPanel.hidden = false;
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            form.reset();
            if (errorMsg) errorMsg.hidden = true;
            successPanel.hidden = true;
            form.hidden = false;
        });
    }
}