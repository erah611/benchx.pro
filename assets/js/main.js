/**
 * BenchX — Smooth Scroll Reveals, Scroll-Spy Navigation, Mobile Drawer & Form Validation
 */
document.documentElement.classList.add('js-reveal-ready');

document.addEventListener('DOMContentLoaded', () => {
    initHeaderScrollAndSpy();
    initMobileNav();
    initScrollReveals();
    initBenchReportForm();
});

function initHeaderScrollAndSpy() {
    const header = document.getElementById('site-header');
    const navLinks = document.querySelectorAll('.desktop-nav .nav-link[data-nav-section]');
    const sections = Array.from(navLinks)
        .map((link) => document.getElementById(link.getAttribute('data-nav-section')))
        .filter(Boolean);

    function onScroll() {
        const scrollY = window.scrollY;

        if (header) {
            header.classList.toggle('is-scrolled', scrollY > 18);
        }

        const triggerLine = scrollY + 180;
        let activeId = '';

        for (const section of sections) {
            if (section.offsetTop <= triggerLine) {
                activeId = section.id;
            }
        }

        navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('data-nav-section') === activeId);
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initMobileNav() {
    const toggleBtn = document.getElementById('mobile-toggle');
    const drawer = document.getElementById('mobile-drawer');

    if (!toggleBtn || !drawer) return;

    function setMenuOpen(open) {
        toggleBtn.setAttribute('aria-expanded', String(open));
        drawer.setAttribute('aria-hidden', String(!open));
        drawer.classList.toggle('is-open', open);
    }

    document.addEventListener('click', (e) => {
        if (e.target.closest('#mobile-toggle')) {
            e.preventDefault();
            setMenuOpen(!drawer.classList.contains('is-open'));
            return;
        }

        if (e.target.closest('#mobile-drawer a')) {
            setMenuOpen(false);
            return;
        }

        if (drawer.classList.contains('is-open') && !e.target.closest('#site-header')) {
            setMenuOpen(false);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
            setMenuOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 860 && drawer.classList.contains('is-open')) {
            setMenuOpen(false);
        }
    }, { passive: true });
}

function initScrollReveals() {
    const revealItems = document.querySelectorAll('.reveal-item');
    if (!revealItems.length) return;

    if (!('IntersectionObserver' in window)) {
        revealItems.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -32px 0px'
    });

    revealItems.forEach((el) => observer.observe(el));
}

function initBenchReportForm() {
    const form = document.getElementById('bench-report-form');
    const emailInput = document.getElementById('em');
    const fileInput = document.getElementById('f');
    const feedback = document.getElementById('form-feedback');

    if (!form) return;

    const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];
    const MAX_BYTES = 10 * 1024 * 1024; // 10 MB

    function showFeedback(text, isSuccess = false) {
        feedback.textContent = text;
        feedback.classList.toggle('is-success', isSuccess);
        feedback.hidden = false;
    }

    function validateFile() {
        if (!fileInput.files || fileInput.files.length === 0) return true;
        const file = fileInput.files[0];
        const ext = (file.name.split('.').pop() || '').toLowerCase();

        if (!ALLOWED_EXTENSIONS.includes(ext)) {
            fileInput.value = '';
            showFeedback('Unsupported file type. Please upload PDF, DOC, DOCX, XLS, XLSX, or CSV.');
            return false;
        }

        if (file.size > MAX_BYTES) {
            fileInput.value = '';
            showFeedback('File exceeds the 10 MB limit. Please choose a smaller file.');
            return false;
        }

        feedback.hidden = true;
        return true;
    }

    fileInput.addEventListener('change', validateFile);
    fileInput.addEventListener('dragenter', () => fileInput.classList.add('is-dragover'));
    fileInput.addEventListener('dragleave', () => fileInput.classList.remove('is-dragover'));
    fileInput.addEventListener('drop', () => fileInput.classList.remove('is-dragover'));

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = emailInput.value.trim();
        const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (!isEmailValid) {
            showFeedback('Please enter a valid work email address.');
            emailInput.focus();
            return;
        }

        if (!validateFile()) return;

        const attached = fileInput.files && fileInput.files[0] ? ` (${fileInput.files[0].name})` : '';
        showFeedback(`Thank you! Your bench report${attached} is ready for ${email}.`, true);
        form.reset();
    });
}