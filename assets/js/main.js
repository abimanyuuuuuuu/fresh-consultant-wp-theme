document.addEventListener("DOMContentLoaded", () => {
  const mobileToggle = document.getElementById("mobileMenuToggle");
  const mobileDrawer = document.getElementById("mobileNavDrawer");

  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener("click", () => {
      mobileDrawer.classList.toggle("hidden");
    });
  }

  const focusSearchBtn = document.getElementById("focusSearchBtn");
  const searchInput = document.getElementById("pelatihanSearchInput");

  if (focusSearchBtn) {
    focusSearchBtn.addEventListener("click", () => {
      if (searchInput) {
        searchInput.scrollIntoView({ behavior: "smooth", block: "center" });
        setTimeout(() => searchInput.focus(), 300);
      } else {
        window.location.href = "/#katalog-pelatihan";
      }
    });
  }
});