import "./components/burgerNav.js";
import "./pages/modales.js";
import "./components/etoiles.js";
import "./components/activeSlide.js";
import "./pages/previewImage.js";
import "./pages/imageSurvol.js";
//import "./components/modifStock.js";
import "./components/modif.js";
import "./components/filtre.js";
import "./components/ajouterChamp.js";
const formulaire = document.getElementById("formCommande");

if (formulaire) {
  await import("./pages/commande/commande.js");
}

const modalDetailcommande = document.getElementById("modalDetailcommande");

if (modalDetailcommande) {
  await import("./pages/commande/modal.js");
}

const formModifCommande = document.getElementById("formModifCommande");

if (formModifCommande) {
  await import("./pages/commande/modification.js");
}

import "./pages/commande/statutCommande.js";

const filtreStatuts = document.getElementById("filtreStatuts");

if (filtreStatuts) {
  import("./pages/commande/filtre.js");
}
