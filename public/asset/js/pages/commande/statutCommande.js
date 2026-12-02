console.log("fichier statut ok");

const divStatut = document.querySelectorAll(".divStatut");
const csrfToken = document.getElementById("csrfToken");

if (divStatut) {
  divStatut.forEach((statut) => {
    const commandeId = statut.dataset.commandeId;
    const id = statut.querySelector(".selectStatut");
    const csrf = csrfToken.value;

    statut.classList.add(id.selectedOptions[0].dataset.classeStatut);
    statut.dataset.statutId = id.value;

    id.addEventListener("change", async () => {
      await recupererDonnees(statut, commandeId, id, csrf);
    });
  });

  const recupererDonnees = async (statut, commandeId, id, csrf) => {
    const formData = new FormData();
    formData.append("id", commandeId);
    formData.append("csrfToken", csrf);
    formData.append("status_id", id.value);

    try {
      const res = await fetch("/modifierStatusCommande", {
        method: "POST",
        body: formData,
      });

      const result = await res.json();

      if (result.succes) {
        const classeStatut = id.selectedOptions[0].dataset.classeStatut;
        statut.classList.remove(statut.dataset.classeStatutCommande);
        statut.classList.add(classeStatut);
        statut.dataset.classeStatutCommande = classeStatut;
        statut.dataset.statutId = id.value;
      } else {
        //const divBlockRetourMessage = statut.querySelector(".divBlockRetourMessage");
        const divBlockRetourMessage = statut.closest(".divCommande").querySelector(".divBlockRetourMessage");
        divBlockRetourMessage.textContent = result.message;
        divBlockRetourMessage.classList.add("erreur");
        id.value = statut.dataset.statutId;

        setTimeout(() => {
          divBlockRetourMessage.textContent = "";
          divBlockRetourMessage.classList.remove("erreur");
        }, 3000);
      }
    } catch (e) {
      console.error(e);
    }
  };
}
