const lienNavbar = document.getElementById("navLiens");
const divMenuBurger = document.getElementById("divMenuBurger");
const burgerBtn = document.getElementById("btnBurger");

const gererToggle = (btn, element) => {
  btn.addEventListener("click", () => {
    const $ouvert = btn.getAttribute("aria-expanded") === "true";

    btn.setAttribute("aria-expanded", !$ouvert);
    element.classList.toggle("hidden");
  });
};

const fermerAuClicExterieur = (btn, div, element) => {
  document.addEventListener("click", (e) => {
    btn.setAttribute("aria-expanded", "false");

    if (!btn.contains(e.target) && !div.contains(e.target)) {
      element.classList.add("hidden");
    }
  });
};

gererToggle(burgerBtn, lienNavbar);
fermerAuClicExterieur(burgerBtn, divMenuBurger, lienNavbar);

export { gererToggle, fermerAuClicExterieur };
