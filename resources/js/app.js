import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.compressImageInput = async (input, maxSize = 1600) => {
    const file = input.files[0];
    if (!file) return null;

    const bitmap = await createImageBitmap(file).catch(() => null);
    if (!bitmap) return file;

    const scale = Math.min(1, maxSize / Math.max(bitmap.width, bitmap.height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(bitmap.width * scale);
    canvas.height = Math.round(bitmap.height * scale);
    canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.85));
    const out = new File([blob], 'cow.jpg', { type: 'image/jpeg' });
    const transfer = new DataTransfer();
    transfer.items.add(out);
    input.files = transfer.files;

    return out;
};

document.addEventListener('click', (event) => {
    const input = event.target;
    if (input instanceof HTMLInputElement && input.type === 'date' && !input.readOnly && !input.disabled) {
        try { input.showPicker(); } catch (e) {}
    }
});

document.addEventListener('click', (event) => {
    const img = event.target instanceof HTMLImageElement ? event.target.closest('img[data-zoom]') : null;
    if (!img) return;

    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 z-[100] flex cursor-zoom-out items-center justify-center bg-black/85 p-4';
    overlay.innerHTML = '<img class="max-h-full max-w-full rounded shadow-2xl" alt=""><button type="button" class="absolute right-4 top-4 rounded-full bg-white/90 px-3 py-1 text-lg font-bold text-gray-800" aria-label="Close">✕</button>';
    const big = overlay.querySelector('img');
    big.src = img.dataset.zoom || img.src;
    big.alt = img.alt;

    const close = () => {
        overlay.remove();
        document.removeEventListener('keydown', onKey);
    };
    const onKey = (e) => { if (e.key === 'Escape') close(); };
    overlay.addEventListener('click', close);
    document.addEventListener('keydown', onKey);
    document.body.appendChild(overlay);
});

Alpine.start();
