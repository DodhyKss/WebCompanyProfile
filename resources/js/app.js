const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.getElementById('mobile-menu');

const adminToggle = document.getElementById('admin-menu-toggle');
const adminSidebar = document.getElementById('admin-sidebar');
const adminOverlay = document.getElementById('admin-sidebar-overlay');
function toggleAdminMenu(open, restoreFocus = false) {
    if (!adminToggle || !adminSidebar || !adminOverlay) return;
    adminSidebar.classList.toggle('-translate-x-full', !open);
    adminOverlay.hidden = !open;
    adminToggle.setAttribute('aria-expanded', String(open));
    if (open) adminSidebar.querySelector('[data-admin-menu-close]')?.focus();
    else if (restoreFocus) adminToggle.focus();
}
adminToggle?.addEventListener('click', () => toggleAdminMenu(adminToggle.getAttribute('aria-expanded') !== 'true'));
adminOverlay?.addEventListener('click', () => toggleAdminMenu(false, true));
document.querySelector('[data-admin-menu-close]')?.addEventListener('click', () => toggleAdminMenu(false, true));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && adminToggle?.getAttribute('aria-expanded') === 'true') toggleAdminMenu(false, true);
});
window.matchMedia('(min-width: 768px)').addEventListener('change', event => {
    if (event.matches) toggleAdminMenu(false);
});

document.querySelectorAll('[data-footer-form]').forEach(form => {
    const selector = form.querySelector('select[name="type"]');
    const updateType = () => form.querySelectorAll('[data-footer-content]').forEach(fieldset => {
        const active = fieldset.dataset.footerContent === selector.value;
        fieldset.hidden = !active;
        fieldset.disabled = !active;
    });
    selector.addEventListener('change', updateType);
    updateType();
    form.querySelector('[data-footer-add]')?.addEventListener('click', () => {
        const links = form.querySelector('[data-footer-links]');
        const row = form.querySelector('[data-footer-link-template]').content.cloneNode(true);
        const index = Number(links.dataset.nextIndex);
        links.dataset.nextIndex = String(index + 1);
        row.querySelectorAll('[data-link-name]').forEach(input => input.name = `content[${index}][${input.dataset.linkName}]`);
        links.appendChild(row);
    });
    form.addEventListener('click', event => {
        const remove = event.target.closest('[data-footer-remove]');
        if (remove) remove.closest('[data-footer-link]').remove();
    });
});

document.querySelectorAll('[data-photo-fallback]').forEach(photo => {
    const useAvatar = () => {
        if (photo.dataset.fallbackApplied) return;
        photo.dataset.fallbackApplied = 'true';
        photo.src = photo.dataset.photoFallback;
        photo.alt = 'Avatar profil sementara';
        photo.classList.add('officer-photo-placeholder');
    };
    photo.addEventListener('error', useAvatar);
    if (photo.complete && photo.naturalWidth === 0) useAvatar();
});

document.querySelectorAll('[data-photo-field]').forEach(field => {
    const input = field.querySelector('[data-photo-input]');
    const preview = field.querySelector('[data-photo-preview]');
    const remove = field.querySelector('[data-photo-remove]');
    let previewUrl;

    function resetPreview() {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        preview.src = preview.dataset.photoOriginal;
        preview.hidden = true;
    }

    input.addEventListener('change', () => {
        resetPreview();
        input.setCustomValidity('');
        const file = input.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            input.setCustomValidity('Pilih foto berformat JPG, PNG, atau WebP.');
        } else if (file.size > 5 * 1024 * 1024) {
            input.setCustomValidity('Ukuran foto maksimal 5 MB.');
        }
        if (!input.checkValidity()) {
            input.reportValidity();
            return;
        }
        if (remove) remove.checked = false;
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        preview.hidden = false;
    });
    remove?.addEventListener('change', () => {
        if (!remove.checked) return;
        input.value = '';
        input.setCustomValidity('');
        resetPreview();
    });
});

function closeMenu(restoreFocus = false) {
    if (!menuToggle || !mobileMenu) return;
    mobileMenu.hidden = true;
    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
    if (restoreFocus) menuToggle.focus();
}

menuToggle?.addEventListener('click', () => {
    const willOpen = menuToggle.getAttribute('aria-expanded') !== 'true';
    mobileMenu.hidden = !willOpen;
    menuToggle.setAttribute('aria-expanded', String(willOpen));
    menuToggle.setAttribute('aria-label', willOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
});

mobileMenu?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => closeMenu()));
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (menuToggle?.getAttribute('aria-expanded') === 'true') closeMenu(true);
    document.querySelectorAll('.nav-dropdown[open]').forEach(dropdown => {
        dropdown.open = false;
        dropdown.querySelector('summary').focus();
    });
});
document.addEventListener('click', event => {
    if (!event.target.closest('.site-header')) closeMenu();
    document.querySelectorAll('.nav-dropdown[open]').forEach(dropdown => {
        if (!dropdown.contains(event.target)) dropdown.open = false;
    });
});
window.matchMedia('(min-width: 1051px)').addEventListener('change', event => {
    if (event.matches) closeMenu();
});

const subjectField = document.getElementById('contact-subject');
function selectInterest(interest) {
    if (!subjectField || !Array.from(subjectField.options).some(option => option.value === interest)) return;
    subjectField.value = interest;
    subjectField.dispatchEvent(new Event('change', { bubbles: true }));
}
document.querySelectorAll('[data-interest]').forEach(link => {
    link.addEventListener('click', () => selectInterest(link.dataset.interest));
});
const product = new URLSearchParams(window.location.search).get('product');
if (product && subjectField && !subjectField.value) selectInterest(product);

const feedback = document.getElementById('contact-errors') ?? document.getElementById('contact-feedback');
if (feedback) {
    feedback.focus({ preventScroll: true });
    feedback.scrollIntoView({ behavior: 'instant', block: 'center' });
}

const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
if (document.body.classList.contains('company-home') && 'IntersectionObserver' in window) {
    const sectionObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            navLinks.forEach(link => {
                const current = new URL(link.href).hash === `#${entry.target.id}`;
                link.classList.toggle('is-active', current);
                if (current) link.setAttribute('aria-current', 'true');
                else link.removeAttribute('aria-current');
            });
        });
    }, { rootMargin: '-20% 0px -60% 0px', threshold: 0 });
    navLinks.forEach(link => {
        const section = document.getElementById(new URL(link.href).hash.slice(1));
        if (section) sectionObserver.observe(section);
    });
}
