// Pop-up masuk dan daftar. Tanpa JavaScript, tautannya membuka halaman /masuk dan /daftar.
const openModal = (id) => {
    const target = document.getElementById(id);
    if (!target?.showModal) return false;
    document.querySelectorAll('dialog[open]').forEach((d) => d.close());
    target.showModal();
    return true;
};

document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-open]');
    if (opener && openModal(opener.dataset.open)) event.preventDefault();

    const menu = document.querySelector('.menu[open]');
    if (menu && (!menu.contains(event.target) || event.target.closest('.menu a'))) menu.open = false;
});

document.querySelectorAll('dialog').forEach((dialog) => {
    // Tutup kalau area gelap di luar kotak yang ditekan.
    dialog.addEventListener('pointerdown', (event) => {
        const box = dialog.getBoundingClientRect();
        const outside = event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
        if (event.target === dialog && outside) dialog.close();
    });
    if ('autoopen' in dialog.dataset) openModal(dialog.id);
});

// Tanggal selesai tidak boleh sebelum tanggal mulai.
const start = document.querySelector('input[name="start_date"]');
const end = document.querySelector('input[name="end_date"]');
start?.addEventListener('change', () => { if (start.value) end.min = start.value; });

// Unggah berkas: tampilkan nama, kecilkan foto besar, dan cek ukuran sebelum dikirim.
const shrink = async (file, max) => {
    const url = URL.createObjectURL(file);
    try {
        const image = new Image();
        image.src = url;
        await image.decode();
        for (const [side, quality] of [[2000, 0.82], [1600, 0.75], [1200, 0.65]]) {
            const scale = Math.min(1, side / Math.max(image.naturalWidth, image.naturalHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.naturalWidth * scale);
            canvas.height = Math.round(image.naturalHeight * scale);
            const context = canvas.getContext('2d');
            context.fillStyle = '#fff';
            context.fillRect(0, 0, canvas.width, canvas.height);
            context.drawImage(image, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise((done) => canvas.toBlob(done, 'image/jpeg', quality));
            if (blob && blob.size <= max) {
                return new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' });
            }
        }
    } catch { /* foto tidak bisa dibaca, biarkan pengecekan ukuran yang memberi tahu */ } finally {
        URL.revokeObjectURL(url);
    }
    return file;
};

const upload = document.querySelector('form[data-upload]');
if (upload) {
    const max = Number(upload.dataset.max);
    const button = upload.querySelector('[data-loading]');
    const label = button.textContent;
    let working = 0;

    upload.querySelectorAll('input[type="file"]').forEach((input) => {
        const box = input.closest('.file');
        const name = box.querySelector('.file-name');
        const error = input.closest('li').querySelector('[data-error]');
        let turn = 0;

        input.addEventListener('change', async () => {
            const mine = ++turn;
            let file = input.files[0];
            error.textContent = '';
            input.removeAttribute('aria-invalid');
            box.classList.toggle('picked', Boolean(file));
            name.textContent = file ? file.name : 'Belum ada file';
            if (!file) return;

            if (file.size > max && file.type.startsWith('image/')) {
                name.textContent = 'Mengecilkan foto...';
                working += 1;
                button.disabled = true;
                file = await shrink(file, max);
                working -= 1;
                button.disabled = working > 0;
                if (mine !== turn) return;
                const list = new DataTransfer();
                list.items.add(file);
                input.files = list.files;
                name.textContent = file.name;
            }

            const wrong = !['application/pdf', 'image/jpeg', 'image/png'].includes(file.type);
            if (wrong || file.size > max) {
                error.textContent = wrong ? 'Pakai file PDF, JPG, atau PNG.' : 'File terlalu besar, maksimal 1 MB.';
                input.setAttribute('aria-invalid', 'true');
                input.value = '';
                box.classList.remove('picked');
                name.textContent = 'Belum ada file';
            }
        });
    });

    upload.addEventListener('submit', () => {
        button.disabled = true;
        button.textContent = button.dataset.loading;
    });
    window.addEventListener('pageshow', () => {
        button.disabled = working > 0;
        button.textContent = label;
    });
}
