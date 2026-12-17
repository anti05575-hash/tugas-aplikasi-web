// File JavaScript tambahan untuk interaksi antarmuka E-TILANG.
document.addEventListener('DOMContentLoaded', () => { document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('click', e => { if (!confirm(el.dataset.confirm || 'Apakah Anda yakin?')) e.preventDefault(); })); });
