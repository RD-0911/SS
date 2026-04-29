(function () {
  const BASE = "<?= base_url() ?>";

  async function clearCachesAndStorage() {
    try {
      localStorage.clear();
      sessionStorage.clear();

      if ('caches' in window) {
        const keys = await caches.keys();
        for (let key of keys) {
          await caches.delete(key);
        }
      }
    } catch (e) {
      console.warn("Error limpiando storage:", e);
    }
  }

  // Si la página viene del BFCache (back/forward cache), forzar recarga
  window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
      location.reload();
    }
  });

  // Controlar botón atrás
  history.pushState(null, '', location.href);
  window.addEventListener('popstate', async function () {
    const path = location.pathname;

    if (path.includes("/panel")) {
      await clearCachesAndStorage();
      await fetch(BASE + "/logout", { method: "POST", credentials: "same-origin" });
      location.replace(BASE + "/auth");
    } else {
      await clearCachesAndStorage();
      location.replace(BASE + "/panel");
    }
  });
})();
