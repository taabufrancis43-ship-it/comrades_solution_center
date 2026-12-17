document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".main-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const open = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
    });
  }

  // Demo-only forms: prevent accidental submission and explain that no data is stored.
  document.querySelectorAll(".demo-form").forEach((form) => {
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const feedback = form.querySelector(".form-feedback");
      if (feedback) {
        feedback.textContent = "This is a user-interface preview. Form processing will be connected when the backend is developed.";
        feedback.classList.add("is-visible");
      }
    });
  });

  // Simple client-side search for the sample marketplace cards.
  const search = document.getElementById("productSearch");
  const grid = document.getElementById("productGrid");
  const empty = document.getElementById("noProducts");
  if (search && grid) {
    search.addEventListener("input", () => {
      const term = search.value.trim().toLowerCase();
      let visible = 0;
      grid.querySelectorAll(".product-card").forEach((card) => {
        const match = card.dataset.name.toLowerCase().includes(term);
        card.hidden = !match;
        if (match) visible++;
      });
      if (empty) empty.hidden = visible !== 0;
    });
  }
});