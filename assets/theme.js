(() => {
  'use strict';

  const STORAGE_KEY = 'prestasiqu-theme';
  const DARK_THEME_COLOR = '#0a241c';
  const root = document.documentElement;
  const systemDark = window.matchMedia('(prefers-color-scheme: dark)');

  const readStored = () => {
    try {
      const value = window.localStorage.getItem(STORAGE_KEY);
      return value === 'dark' || value === 'light' ? value : null;
    } catch (error) {
      return null;
    }
  };

  const saveStored = (theme) => {
    try {
      window.localStorage.setItem(STORAGE_KEY, theme);
    } catch (error) {
      /* Penyimpanan tidak tersedia (mode privat) — tema tetap berjalan per sesi. */
    }
  };

  const resolveTheme = () => readStored() || (systemDark.matches ? 'dark' : 'light');

  const syncControls = (theme) => {
    const isDark = theme === 'dark';
    const label = isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
      button.setAttribute('aria-pressed', String(isDark));
      button.setAttribute('aria-label', label);
      button.setAttribute('title', label);
    });

    document.querySelectorAll('[data-theme-toggle-label]').forEach((text) => {
      text.textContent = isDark ? 'Mode terang' : 'Mode gelap';
    });
  };

  const syncMeta = (theme) => {
    document.querySelectorAll('meta[name="theme-color"]').forEach((meta) => {
      if (!meta.dataset.lightContent) {
        meta.dataset.lightContent = meta.getAttribute('content') || '';
      }
      meta.setAttribute(
        'content',
        theme === 'dark' ? DARK_THEME_COLOR : meta.dataset.lightContent
      );
    });
  };

  const applyTheme = (theme) => {
    root.dataset.theme = theme;
    syncControls(theme);
    syncMeta(theme);
  };

  // Terapkan sebelum paint pertama agar tidak ada kedipan tema.
  applyTheme(resolveTheme());

  const toggleTheme = () => {
    const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    saveStored(next);
  };

  const bindControls = () => {
    // Tombol baru tersedia setelah DOM selesai diparse.
    syncControls(root.dataset.theme === 'dark' ? 'dark' : 'light');
  };

  // Pasang delegasi klik segera agar tombol tetap merespons meski halaman lambat termuat.
  document.addEventListener('click', (event) => {
    const target = event.target instanceof Element
      ? event.target.closest('[data-theme-toggle]')
      : null;
    if (target) toggleTheme();
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindControls, { once: true });
  } else {
    bindControls();
  }

  // Ikuti perubahan preferensi sistem selama pengguna belum memilih manual.
  const onSystemChange = () => {
    if (readStored()) return;
    applyTheme(resolveTheme());
  };

  if (typeof systemDark.addEventListener === 'function') {
    systemDark.addEventListener('change', onSystemChange);
  } else if (typeof systemDark.addListener === 'function') {
    systemDark.addListener(onSystemChange);
  }

  // Sinkronkan tema antar-tab.
  window.addEventListener('storage', (event) => {
    if (event.key !== STORAGE_KEY) return;
    applyTheme(resolveTheme());
  });
})();
