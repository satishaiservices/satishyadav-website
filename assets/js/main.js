'use strict';

/**
 * Er. Satish Yadav — Client-Side Security & Interactive Controller
 * Strict Vanilla JavaScript • Zero External JS Dependencies beyond Bootstrap 5
 */
document.addEventListener('DOMContentLoaded', () => {
    const RECAPTCHA_SITE_KEY = '6LdSRz4uAAAAAEyP-f1qE5ohCmXxPO5zZHAewBb5';
    const HERO_DAY_VIDEO = 'assets/media/hero-day.mp4';
    const HERO_NIGHT_VIDEO = 'assets/media/hero-night.mp4';
    const VIDEO_CHECK_INTERVAL_MS = 60000;

    /* ======================================================================
       1. TIME-BASED DAY/NIGHT HERO VIDEO SWITCHER & THEME SYNC
       ====================================================================== */
    const heroVideo = document.getElementById('heroVideo');
    const themeToggleBtn = document.getElementById('themeToggle');
    const metaThemeColor = document.getElementById('metaThemeColor');
    let currentVideoSrc = '';
    let userOverrodeTheme = false;

    const isDaytimeHours = () => {
        const hour = new Date().getHours();
        return hour >= 6 && hour < 18;
    };

    const applyThemeAndVideo = (theme) => {
        const normalizedTheme = theme === 'day' ? 'day' : 'night';
        const isDay = normalizedTheme === 'day';
        const bsTheme = isDay ? 'light' : 'dark';

        document.body.classList.remove('theme-day', 'theme-night');
        document.body.classList.add(isDay ? 'theme-day' : 'theme-night');
        document.documentElement.setAttribute('data-bs-theme', bsTheme);

        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', isDay ? '#FAF6F1' : '#140E0B');
        }

        if (themeToggleBtn) {
            const labelEl = themeToggleBtn.querySelector('.theme-label');
            themeToggleBtn.setAttribute('aria-pressed', isDay ? 'false' : 'true');
            if (labelEl) {
                labelEl.textContent = isDay ? 'Day' : 'Night';
            }
        }

        if (!heroVideo) {
            return;
        }

        const targetSrc = isDay ? HERO_DAY_VIDEO : HERO_NIGHT_VIDEO;

        if (currentVideoSrc !== targetSrc) {
            currentVideoSrc = targetSrc;
            heroVideo.src = targetSrc;
            heroVideo.load();

            const playPromise = heroVideo.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(() => {
                    // Autoplay may be blocked by browser policy or missing local media stub; fail silently.
                });
            }
        }
    };

    const syncThemeAndHeroVideoByTime = () => {
        if (userOverrodeTheme) {
            return;
        }
        applyThemeAndVideo(isDaytimeHours() ? 'day' : 'night');
    };

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            userOverrodeTheme = true;
            const isCurrentlyDay = document.body.classList.contains('theme-day');
            applyThemeAndVideo(isCurrentlyDay ? 'night' : 'day');
        });
    }

    syncThemeAndHeroVideoByTime();
    window.setInterval(syncThemeAndHeroVideoByTime, VIDEO_CHECK_INTERVAL_MS);

    /* ======================================================================
       2. NAVBAR UX, HOVER DROPDOWN & EDUCATION TAB AUTO-ACTIVATION
       ====================================================================== */
    const siteHeader = document.getElementById('siteHeader');
    const downloadDropdownItem = document.getElementById('downloadDropdownItem');
    const downloadToggle = document.getElementById('downloadDropdown');
    const navEducationLink = document.getElementById('navEducationLink');
    const navbarCollapse = document.getElementById('navbarContent');

    // Hover behavior for Download dropdown on desktop (>= 992px), preserving click/tap everywhere
    if (downloadDropdownItem && downloadToggle && typeof bootstrap !== 'undefined') {
        const desktopQuery = window.matchMedia('(min-width: 992px)');

        downloadDropdownItem.addEventListener('mouseenter', () => {
            if (desktopQuery.matches) {
                bootstrap.Dropdown.getOrCreateInstance(downloadToggle).show();
            }
        });

        downloadDropdownItem.addEventListener('mouseleave', () => {
            if (desktopQuery.matches) {
                bootstrap.Dropdown.getOrCreateInstance(downloadToggle).hide();
            }
        });
    }

    // Activate #education-tab when clicking top navbar Education link
    if (navEducationLink && typeof bootstrap !== 'undefined') {
        navEducationLink.addEventListener('click', (event) => {
            const aboutSection = document.getElementById('about');
            const educationTabTrigger = document.querySelector('#education-tab');

            if (aboutSection) {
                event.preventDefault();
                aboutSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            if (educationTabTrigger) {
                bootstrap.Tab.getOrCreateInstance(educationTabTrigger).show();
            }
        });
    }

    // Auto-close mobile navbar collapse when any navigation/action link inside it is clicked
    if (navbarCollapse && typeof bootstrap !== 'undefined') {
        const navLinks = navbarCollapse.querySelectorAll('a.nav-link, a.dropdown-item');

        navLinks.forEach((link) => {
            link.addEventListener('click', () => {
                if (link.classList.contains('dropdown-toggle')) {
                    return;
                }

                if (navbarCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(navbarCollapse).hide();
                }
            });
        });
    }

    /* ======================================================================
       3. FLOATING GO-TO-TOP BUTTON & HEADER ELEVATION
       ====================================================================== */
    const goToTopBtn = document.getElementById('goToTopBtn');

    const handleScrollState = () => {
        const scrollY = window.scrollY || window.pageYOffset || 0;

        if (siteHeader) {
            siteHeader.classList.toggle('is-scrolled', scrollY > 20);
        }

        if (goToTopBtn) {
            goToTopBtn.classList.toggle('is-visible', scrollY > 300);
        }
    };

    window.addEventListener('scroll', handleScrollState, { passive: true });
    handleScrollState();

    if (goToTopBtn) {
        goToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ======================================================================
       4. ANTI-HACKING FORM VALIDATION & AJAX RECAPTCHA V3 SUBMISSION
       ====================================================================== */
    const contactForm = document.getElementById('contactForm');
    const formAlert = document.getElementById('formAlert');
    const submitBtn = document.getElementById('contactSubmitBtn');

    const SECURITY_PATTERNS = [
        { label: 'HTML/XML tags', regex: /<[^>]*>/ },
        { label: 'javascript: URI', regex: /javascript\s*:/i },
        { label: 'inline onerror handler', regex: /onerror\s*=/i },
        { label: 'inline onload handler', regex: /onload\s*=/i },
        { label: 'eval() call', regex: /eval\s*\(/i },
        { label: 'PHP opening tag', regex: /<\?/ },
        { label: 'SQL UNION SELECT', regex: /\bUNION\s+(?:ALL\s+)?SELECT\b/i },
        { label: 'SQL DROP TABLE', regex: /\bDROP\s+TABLE\b/i },
        { label: 'SQL tautology injection', regex: /\bOR\s+['"]?\d+['"]?\s*=\s*['"]?\d+/i },
        { label: 'SQL comment terminator (;--)', regex: /;--/ },
        { label: 'SQL comment sequence (--)', regex: /--/ }
    ];

    const showFormAlert = (type, message) => {
        if (!formAlert) {
            return;
        }
        formAlert.className = `alert alert-${type} mb-4`;
        formAlert.textContent = message;
        formAlert.classList.remove('d-none');
        formAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    const hideFormAlert = () => {
        if (!formAlert) {
            return;
        }
        formAlert.className = 'alert d-none';
        formAlert.textContent = '';
    };

    const setSubmittingState = (isSubmitting) => {
        if (!submitBtn) {
            return;
        }
        const btnText = submitBtn.querySelector('.btn-text');
        const spinner = submitBtn.querySelector('.spinner-border');

        submitBtn.disabled = isSubmitting;
        if (btnText) {
            btnText.textContent = isSubmitting ? 'Verifying & Sending...' : 'Send Encrypted Inquiry';
        }
        if (spinner) {
            spinner.classList.toggle('d-none', !isSubmitting);
        }
    };

    const detectUnsafePayload = (value) => {
        if (!value) {
            return null;
        }
        // Global HTML tag scan check + specific injection signature checks
        const htmlMatches = value.match(/<[^>]*>/g);
        if (htmlMatches && htmlMatches.length > 0) {
            return 'HTML/XML tags';
        }
        for (const rule of SECURITY_PATTERNS) {
            if (rule.regex.test(value)) {
                return rule.label;
            }
        }
        return null;
    };

    const executeRecaptcha = () => new Promise((resolve, reject) => {
        if (typeof window.grecaptcha === 'undefined' || typeof window.grecaptcha.ready !== 'function') {
            reject(new Error('Security verification (reCAPTCHA v3) failed to load. Please refresh the page and try again.'));
            return;
        }

        window.grecaptcha.ready(() => {
            window.grecaptcha
                .execute(RECAPTCHA_SITE_KEY, { action: 'contact_form' })
                .then(resolve)
                .catch(() => reject(new Error('reCAPTCHA verification could not be completed. Please try again.')));
        });
    });

    if (contactForm) {
        const nameInput = contactForm.querySelector('#contactName');
        const emailInput = contactForm.querySelector('#contactEmail');
        const contactInput = contactForm.querySelector('#contactPhone');
        const subjectInput = contactForm.querySelector('#contactSubject');
        const messageInput = contactForm.querySelector('#contactMessage');
        const honeypotInput = contactForm.querySelector('#company_fax');

        const clearFieldInvalid = (el) => {
            if (el) {
                el.classList.remove('is-invalid');
            }
        };

        [nameInput, emailInput, contactInput, subjectInput, messageInput].forEach((field) => {
            if (field) {
                field.addEventListener('input', () => clearFieldInvalid(field));
                field.addEventListener('change', () => clearFieldInvalid(field));
            }
        });

        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            hideFormAlert();

            // Honeypot check
            if (honeypotInput && honeypotInput.value.trim() !== '') {
                showFormAlert('danger', 'Automated submission blocked.');
                return;
            }

            // Mandatory validation on Name, Email, Contact, Subject (Message is optional)
            const fieldsToValidate = [
                { el: nameInput, label: 'Name', min: 2 },
                { el: emailInput, label: 'Email', min: 5, isEmail: true },
                { el: contactInput, label: 'Contact', min: 7, isPhone: true },
                { el: subjectInput, label: 'Subject', min: 4 }
            ];

            let hasValidationError = false;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            const phoneRegex = /^[+\d()\s-]{7,30}$/;

            for (const item of fieldsToValidate) {
                const el = item.el;
                if (!el) {
                    continue;
                }

                const val = el.value.trim();
                let invalid = val.length < item.min;

                if (!invalid && item.isEmail && !emailRegex.test(val)) {
                    invalid = true;
                }
                if (!invalid && item.isPhone && !phoneRegex.test(val)) {
                    invalid = true;
                }

                el.classList.toggle('is-invalid', invalid);
                if (invalid) {
                    hasValidationError = true;
                }
            }

            if (messageInput && messageInput.value.trim().length > 3000) {
                messageInput.classList.add('is-invalid');
                hasValidationError = true;
            }

            if (hasValidationError) {
                contactForm.classList.add('was-validated');
                showFormAlert('warning', 'Please complete all required fields (Name, Email, Contact, and Subject) with valid information.');
                return;
            }

            // Anti-hacking payload scan across all 5 form fields (especially Message)
            const allInputs = [
                { label: 'Name', el: nameInput },
                { label: 'Email', el: emailInput },
                { label: 'Contact', el: contactInput },
                { label: 'Subject', el: subjectInput },
                { label: 'Message', el: messageInput }
            ];

            for (const entry of allInputs) {
                if (!entry.el) {
                    continue;
                }
                const threat = detectUnsafePayload(entry.el.value);
                if (threat) {
                    entry.el.classList.add('is-invalid');
                    entry.el.focus();
                    showFormAlert(
                        'danger',
                        `Security Warning: Submission blocked because "${entry.label}" contains disallowed characters or patterns (${threat}). Please remove HTML, script, PHP, or SQL sequences and try again.`
                    );
                    return;
                }
            }

            setSubmittingState(true);

            try {
                const recaptchaToken = await executeRecaptcha();
                const formData = new FormData(contactForm);
                formData.set('recaptcha_token', recaptchaToken);

                const response = await fetch('send-mail.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                let payload = null;
                try {
                    payload = await response.json();
                } catch {
                    payload = null;
                }

                if (!response.ok || !payload || payload.success !== true) {
                    const errorMessage = (payload && typeof payload.message === 'string' && payload.message.trim() !== '')
                        ? payload.message
                        : 'Unable to send your message right now. Please try again later.';
                    showFormAlert('danger', errorMessage);
                    return;
                }

                const successMessage = (typeof payload.message === 'string' && payload.message.trim() !== '')
                    ? payload.message
                    : 'Thank you! Your encrypted inquiry has been delivered successfully.';

                showFormAlert('success', successMessage);
                contactForm.reset();
                contactForm.classList.remove('was-validated');
                [nameInput, emailInput, contactInput, subjectInput, messageInput].forEach(clearFieldInvalid);
            } catch (err) {
                const msg = err instanceof Error && err.message
                    ? err.message
                    : 'Network error occurred while sending your inquiry. Please verify your connection and retry.';
                showFormAlert('danger', msg);
            } finally {
                setSubmittingState(false);
            }
        });
    }
});
