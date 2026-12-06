import { gererToggle, fermerAuClicExterieur } from "../../components/burgerNav.js";
import { afficheDetailCommande, gererAnnulationCommande, fermerModalCommande } from "./modal.js";

console.log("filtre ok");

const formFiltreCommande = document.getElementById("formFiltreCommande");
const btnStatuts = document.getElementById("btnStatuts");
const filtreStatuts = document.getElementById("filtreStatuts");
const divFiltreStatuts = document.getElementById("divFiltreStatuts");
const btnPrestas = document.getElementById("btnPrestas");
const filtrePrestas = document.getElementById("filtrePrestas");
const divFiltrePrestas = document.getElementById("divFiltrePrestas");
const btnPeriode = document.getElementById("btnPeriode");
const filtrePeriode = document.getElementById("filtrePeriode");
const divFiltrePeriode = document.getElementById("divFiltrePeriode");
const divListeCommande = document.getElementById("divListeCommande");
const reinitialiserFiltre = document.getElementById("reinitialiserFiltre");
const divNbFiltre = document.getElementById("divNbFiltre");
const nbFiltre = document.getElementById("nbFiltre");

gererToggle(btnStatuts, filtreStatuts);
fermerAuClicExterieur(btnStatuts, divFiltreStatuts, filtreStatuts);

gererToggle(btnPrestas, filtrePrestas);
fermerAuClicExterieur(btnPrestas, divFiltrePrestas, filtrePrestas);

gererToggle(btnPeriode, filtrePeriode);
fermerAuClicExterieur(btnPeriode, divFiltrePeriode, filtrePeriode);

const nbCommandeFiltre = (form) => {
  const inputsRempli = [];

  form.forEach((value) => {
    if (value !== "") inputsRempli.push(value);
  });

  if (inputsRempli.length > 0) {
    divNbFiltre.classList.remove("hidden");
    divNbFiltre.classList.add("block");
    nbFiltre.textContent = inputsRempli.length;
  } else {
    divNbFiltre.classList.remove("block");
    divNbFiltre.classList.add("hidden");
  }

  console.log(inputsRempli.length);
  console.log(inputsRempli);
};

const filtrerCommande = async () => {
  const formData = new FormData(formFiltreCommande);
  const filtre = new URLSearchParams(formData);

  try {
    const res = await fetch(`/commandesFiltre?${filtre.toString()}`, {
      method: "GET",
    });

    const result = await res.text();
    divListeCommande.innerHTML = result;
    afficheDetailCommande();
    fermerModalCommande();
    gererAnnulationCommande();
    nbCommandeFiltre(formData);
  } catch (e) {
    console.error(e);
  }
};

const inputsStatut = document.querySelectorAll('input[name="status_id[]"]');
const inputsPresta = document.querySelectorAll('input[name="presta_id[]"]');
const inputDateDebut = document.getElementById("inputDateDebut");
const inputDateFin = document.getElementById("inputDateFin");
const rechercheClient = document.getElementById("rechercheClient");
const recherchePlatBoisson = document.getElementById("recherchePlatBoisson");

inputsStatut.forEach((input) => {
  input.addEventListener("change", filtrerCommande);
});

inputsPresta.forEach((input) => {
  input.addEventListener("change", filtrerCommande);
});

inputDateDebut.addEventListener("change", filtrerCommande);
inputDateFin.addEventListener("change", filtrerCommande);

recherchePlatBoisson.addEventListener("input", filtrerCommande);
rechercheClient.addEventListener("input", filtrerCommande);

reinitialiserFiltre.addEventListener("click", () => {
  formFiltreCommande.reset();
  filtrerCommande();
});
