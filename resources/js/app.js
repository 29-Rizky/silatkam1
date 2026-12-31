const toggle = document.querySelector('#nav-toggle');
const menu = document.querySelector('#nav-menu');
toggle?.addEventListener('click', () => {
    const open = menu.classList.toggle('hidden');
    toggle.setAttribute('aria-expanded', String(!open));
    menu.classList.toggle('flex', !open);
});

const foto = document.querySelector('#foto');
foto?.addEventListener('change', () => {
    const file = foto.files[0];
    const preview = document.querySelector('#preview');
    const wrap = document.querySelector('#preview-wrap');
    preview?.classList.add('hidden');
    wrap?.classList.add('hidden');
    if (!file || !preview) return;
    if (file.size > 2 * 1024 * 1024) {
        alert('Foto maksimal 2 MB.');
        foto.value = '';
        return;
    }
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
    wrap?.classList.remove('hidden');
});
