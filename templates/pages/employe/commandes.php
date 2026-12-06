<?php require_once(APP_ROOT.'/templates/layouts/header.php');?>
<?php require_once(APP_ROOT.'/templates/layouts/pageBanner.php');?>
<?php require_once(APP_ROOT.'/templates/layouts/liensCarteCommande.php');?>


<?php /** @var object $commandes */ ?>
<?php /** @var object $listeStatuts */ ?>
<?php /** @var object $listePrestas */ ?>
<?php /** @var object $statuts */ ?>
<?php /** @var string $statut */ ?>
<?php /** @var string $csrfToken */ ?>
<?php /** @var string $pageCommande */?>

<div class="contenue-page">

  <!-- FILTRE -->
  <div>
    <form id="formFiltreCommande" class="flex flex-col gap-6" action="/commandesFiltre" method="get">
      <div class="flex justify-evenly items-center">
          <input id="recherchePlatBoisson" class="petit-input bg-fond-carte/60" name="plat_boisson" type="text" placeholder="Plat, Boisson">
          <input class="petit-input bg-fond-carte/60" type="text" name="commande_user" placeholder="Dupont, Jean, #455" id="rechercheClient">
      </div>
      <div class="flex justify-evenly items-center flex-wrap gap-y-6">
        <div id="divFiltreStatuts" class="relative">
          <button id="btnStatuts" class="flex gap-1 items-center hover:text-primary" type="button" aria-expanded="false">
            Statuts
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
          </button>
          
          <div id="filtreStatuts" class="bg-fond-carte rounded-2xl absolute top-8 -left-12 md:-left-20 z-10 py-2 px-3 min-w-max hidden">
            <?php foreach($listeStatuts as $statutFiltre): ?>
              <label class="flex items-center gap-2 text-sm py-1 cursor-pointer"
                for="statut-<?= $statutFiltre->getStatusId() ?>">
                <input class="accent-primary" type="checkbox" name="status_id[]"
                id="statut-<?= $statutFiltre->getStatusId() ?>"
                value="<?= $statutFiltre->getStatusId() ?>">
                <?= htmlspecialchars($statutFiltre->getLibelle()) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div id="divFiltrePrestas" class="relative">
          <button id="btnPrestas" class="flex gap-1 items-center hover:text-primary" type="button" aria-expanded="false">
            Prestations
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
          </button>
          
          <div id="filtrePrestas" class="bg-fond-carte rounded-2xl absolute top-8 -left-4 z-10 py-2 px-6 min-w-max hidden">
            <?php foreach($listePrestas as $prestaFiltre): ?>
              <label class="flex items-center gap-2 text-sm py-1 cursor-pointer"
                for="presta-<?= $prestaFiltre->getPrestationId() ?>">
                <input class="accent-primary" type="checkbox" name="presta_id[]"
                id="presta-<?= $prestaFiltre->getPrestationId() ?>"
                value="<?= $prestaFiltre->getPrestationId() ?>">
                <?= htmlspecialchars($prestaFiltre->getNomPresta()) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div id="divFiltrePeriode" class="relative">
            <button id="btnPeriode" class="flex gap-1 items-center hover:text-primary" type="button" aria-expanded="false">
              Periode livraison
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
              </svg>
            </button>
          <div id="filtrePeriode" class="bg-fond-carte rounded-2xl absolute top-8 -left-8 z-10 text-center py-2 px-4 hidden">
            <div>
              <label for="">Date de debut</label>
              <input class="petit-input appearance-none w-fit" type="date" name="date_debut" id="inputDateDebut">
            </div>
            <div>
              <label for="">Date de fin</label>
              <input class="petit-input w-fit" type="date" name="date_fin" id="inputDateFin">
            </div>
          </div>
        </div>
        <div class="basis-full md:basis-auto ml-auto md:ml-0 flex justify-end relative">

          <div id="divNbFiltre" class="absolute -top-4 right-2 hidden">
            <div class="bg-texte rounded-full w-5 h-5 flex items-center justify-center">
              <span id="nbFiltre" class="text-xs text-fond-carte"></span>
            </div>
          </div>

          <button id="reinitialiserFiltre" class="btn-form-dark px-4 text-sm hover:bg-texte/60" type="button" >Réinitialiser les filtres</button>
        </div>
      </div>
    </form>
  </div>
  <div id="divListeCommande">
    <?php include(APP_ROOT.'/templates/partials/commandes.php');?>
  </div>

</div>


<?php require_once(APP_ROOT.'/templates/layouts/footer.php');?>