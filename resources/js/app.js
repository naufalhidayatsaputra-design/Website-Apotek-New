// Menu navigasi mobile
document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
    const menu = document.getElementById(button.getAttribute('aria-controls'));
    if (!menu) return;

    button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!open));
        menu.classList.toggle('hidden', open);
    });
});

// Fallback gambar: tampilkan placeholder jika gambar gagal dimuat
document.querySelectorAll('img[data-product-img]').forEach((img) => {
    const showPlaceholder = () => {
        img.hidden = true;
        const placeholder = img.parentElement.querySelector('[data-img-placeholder]');
        if (placeholder) placeholder.classList.remove('hidden');
    };

    img.addEventListener('error', showPlaceholder);
    if (img.complete && img.naturalWidth === 0) showPlaceholder();
});

// Dialog konfirmasi untuk form berbahaya (mis. hapus)
const dialog = document.getElementById('confirm-dialog');

if (dialog) {
    const message = dialog.querySelector('[data-confirm-message]');
    const accept = dialog.querySelector('[data-confirm-accept]');
    const cancel = dialog.querySelector('[data-confirm-cancel]');
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') return;
            event.preventDefault();
            pendingForm = form;
            message.textContent = form.dataset.confirm;
            dialog.showModal();
        });
    });

    accept.addEventListener('click', () => {
        dialog.close();
        if (pendingForm) {
            pendingForm.dataset.confirmed = '1';
            pendingForm.requestSubmit();
        }
    });

    cancel.addEventListener('click', () => {
        pendingForm = null;
        dialog.close();
    });
}

// Status "memproses" pada tombol submit agar tidak terkirim dua kali
document.querySelectorAll('form[data-busy-text]').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        if (!button || form.dataset.confirm && form.dataset.confirmed !== '1') return;
        // Ditunda agar nilai tombol tetap ikut terkirim dan event submit selesai dahulu.
        setTimeout(() => {
            button.disabled = true;
            button.textContent = form.dataset.busyText;
        }, 0);
    });
});

// Pratinjau gambar sebelum diunggah
document.querySelectorAll('input[type="file"][data-image-preview]').forEach((input) => {
    const target = document.getElementById(input.dataset.imagePreview);
    if (!target) return;

    input.addEventListener('change', () => {
        const file = input.files && input.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        target.src = URL.createObjectURL(file);
        target.hidden = false;
    });
});
