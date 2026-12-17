(function () {
    'use strict';
    // Sinkron di <head>: tema diterapkan sebelum halaman digambar agar tidak berkedip.
    const root = document.documentElement;
    let theme = null;
    try { theme = localStorage.getItem('wpitv-v2-theme'); } catch { /* Penyimpanan bisa tidak tersedia. */ }
    if (theme !== 'dark' && theme !== 'light') {
        theme = window.matchMedia?.('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    root.classList.toggle('dark', theme === 'dark');
    root.setAttribute('data-theme', theme);
})();
