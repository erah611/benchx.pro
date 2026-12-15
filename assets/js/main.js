/**
 * BenchX — Scroll Reveals, Navigation, File Upload & PHP Form Submission
 */
document.documentElement.classList.add('js-reveal-ready');

document.addEventListener('DOMContentLoaded', () => {
    initHeaderScrollAndSpy();
    initMobileNav();
    initScrollReveals();
    initBenchReportForm();
    initContactPageForm();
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
        if (!sections.length) return;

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
    }, { threshold: 0.1, rootMargin: '0px 0px -32px 0px' });

    revealItems.forEach((el) => observer.observe(el));
}

function isAllowedUpload(file) {
    const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'];
    const MAX_BYTES = 10 * 1024 * 1024; // 10 MB
    const ext = (file.name.split('.').pop() || '').toLowerCase();

    if (!ALLOWED_EXTENSIONS.includes(ext)) {
        return { ok: false, error: 'Unsupported file type. Please upload PDF, DOC, DOCX, XLS, XLSX, or CSV.' };
    }
    if (file.size > MAX_BYTES) {
        return { ok: false, error: 'File exceeds the 10 MB limit. Please choose a smaller file.' };
    }
    return { ok: true, error: '' };
}

function stampFormLoadTime(form) {
    const loadedInput = form.querySelector('input[name="form_loaded_at"]');
    if (loadedInput) {
        loadedInput.value = String(Math.floor(Date.now() / 1000));
    }
}

function applyUrlRedirectStatus(feedbackEl, successCopy, errorCopy) {
    const params = new URLSearchParams(window.location.search);
    const status = params.get('status');
    if (!status || !feedbackEl) return;

    if (status === 'success') {
        feedbackEl.textContent = successCopy;
        feedbackEl.classList.add('is-success');
        feedbackEl.hidden = false;
    } else if (status === 'error' || status === 'file_error') {
        feedbackEl.textContent = errorCopy;
        feedbackEl.classList.remove('is-success');
        feedbackEl.hidden = false;
    }
}

/* Home page quick bench report form */
function initBenchReportForm() {
    const form = document.getElementById('bench-report-form');
    if (!form) return;

    const emailInput = document.getElementById('em');
    const fileInput = document.getElementById('f');
    const feedback = document.getElementById('form-feedback');
    const submitBtn = form.querySelector('button[type="submit"]');

    stampFormLoadTime(form);
    applyUrlRedirectStatus(
        feedback,
        'Thank you! Your bench report has been sent to our team.',
        'Please check your work email and file format (PDF, Word, Excel, or CSV under 10 MB).'
    );

    function showFeedback(text, isSuccess = false) {
        feedback.textContent = text;
        feedback.classList.toggle('is-success', isSuccess);
        feedback.hidden = false;
    }

    function validateFile() {
        if (!fileInput.files || fileInput.files.length === 0) return true;
        const result = isAllowedUpload(fileInput.files[0]);
        if (!result.ok) {
            fileInput.value = '';
            showFeedback(result.error);
            return false;
        }
        feedback.hidden = true;
        return true;
    }

    fileInput.addEventListener('change', validateFile);
    fileInput.addEventListener('dragenter', () => fileInput.classList.add('is-dragover'));
    fileInput.addEventListener('dragleave', () => fileInput.classList.remove('is-dragover'));
    fileInput.addEventListener('drop', () => fileInput.classList.remove('is-dragover'));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = emailInput.value.trim();
        const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (!isEmailValid) {
            showFeedback('Please enter a valid work email address.');
            emailInput.focus();
            return;
        }

        if (!validateFile()) return;

        const originalBtnText = submitBtn ? submitBtn.textContent : 'Send report';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
        }

        try {
            const response = await fetch(form.getAttribute('action') || 'contact-submit.php', {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();

            if (data.ok) {
                showFeedback(data.message, true);
                form.reset();
                stampFormLoadTime(form);
            } else {
                showFeedback(data.message || 'Unable to send your bench report.');
            }
        } catch (err) {
            form.submit();
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            }
        }
    });
}

/* Contact page form */
function initContactPageForm() {
    const form = document.getElementById('contact-bench-form');
    if (!form) return;

    const firstNameInput = document.getElementById('first-name');
    const lastNameInput = document.getElementById('last-name');
    const emailInput = document.getElementById('work-email');
    const companyInput = document.getElementById('company-name');
    const fileBox = document.getElementById('contact-file-box');
    const chooseBtn = document.getElementById('contact-choose-btn');
    const fileInput = document.getElementById('contact-file');
    const fileNameText = document.getElementById('contact-file-name');
    const feedback = document.getElementById('contact-feedback');
    const submitBtn = document.getElementById('contact-submit-btn');

    stampFormLoadTime(form);
    applyUrlRedirectStatus(
        feedback,
        'Thank you! Your message has been sent to our team.',
        'Please complete all required fields and verify your attachment (max 10 MB).'
    );

    function showFeedback(text, isSuccess = false) {
        feedback.textContent = text;
        feedback.classList.toggle('is-success', isSuccess);
        feedback.hidden = false;
    }

    function applySelectedFile(files) {
        if (!files || files.length === 0) {
            fileNameText.textContent = 'No file chosen';
            fileNameText.style.color = '';
            return true;
        }
        const result = isAllowedUpload(files[0]);
        if (!result.ok) {
            fileInput.value = '';
            fileNameText.textContent = 'No file chosen';
            fileNameText.style.color = '';
            showFeedback(result.error);
            return false;
        }
        feedback.hidden = true;
        fileNameText.textContent = files[0].name;
        fileNameText.style.color = '#111111';
        return true;
    }

    chooseBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
    });

    fileBox.addEventListener('click', () => fileInput.click());

    fileBox.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileBox.classList.add('is-dragover');
    });

    fileBox.addEventListener('dragleave', () => {
        fileBox.classList.remove('is-dragover');
    });

    fileBox.addEventListener('drop', (e) => {
        e.preventDefault();
        fileBox.classList.remove('is-dragover');
        if (e.dataTransfer && e.dataTransfer.files.length > 0) {
            if (applySelectedFile(e.dataTransfer.files)) {
                fileInput.files = e.dataTransfer.files;
            }
        }
    });

    fileInput.addEventListener('change', () => applySelectedFile(fileInput.files));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const firstName = firstNameInput.value.trim();
        const lastName = lastNameInput.value.trim();
        const email = emailInput.value.trim();
        const company = companyInput.value.trim();
        const isEmailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (!firstName || !lastName) {
            showFeedback('Please enter your first and last name.');
            (!firstName ? firstNameInput : lastNameInput).focus();
            return;
        }

        if (!isEmailValid) {
            showFeedback('Please enter a valid work email address.');
            emailInput.focus();
            return;
        }

        if (!company) {
            showFeedback('Please enter your company name.');
            companyInput.focus();
            return;
        }

        if (!applySelectedFile(fileInput.files)) return;

        const originalBtnText = submitBtn ? submitBtn.textContent : 'Submit';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
        }

        try {
            const response = await fetch(form.getAttribute('action') || 'contact-submit.php', {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();

            if (data.ok) {
                showFeedback(data.message, true);
                form.reset();
                fileNameText.textContent = 'No file chosen';
                fileNameText.style.color = '';
                stampFormLoadTime(form);
            } else {
                showFeedback(data.message || 'Unable to submit your inquiry right now.');
            }
        } catch (err) {
            form.submit();
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
            }
        }
    });
}