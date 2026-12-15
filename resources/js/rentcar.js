import '../scss/rentcar.scss';

document.querySelectorAll('[data-sandi]').forEach((button) => {
    const field = document.getElementById(button.dataset.sandi);
    if (!field) return;

    button.hidden = false;
    button.addEventListener('click', () => {
        const tampil = field.type === 'password';
        field.type = tampil ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(tampil));
    });
});
