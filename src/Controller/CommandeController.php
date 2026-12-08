<?php

namespace App\Controller;

use App\Service\CommandeService;
use App\Factory\ContainerId;
use App\Service\BoissonService;
use App\Service\CalculPrixService;
use App\Service\MenuService;
use App\Service\PrestationService;
use App\Service\UserService;
use App\Service\AffichageStatutService;
use Exception;

class CommandeController extends Controller
{
  private CommandeService $commandeService;
  private PrestationService $prestationService;
  private UserService $userService;
  private MenuService $menuService;
  private BoissonService $boissonService;
  private CalculPrixService $calculPrixService;
  private AffichageStatutService $affichageStatutService;

  public function __construct() {
    parent::__construct();
    $this->commandeService = ContainerId::getCommandeService();
    $this->prestationService = ContainerId::getPrestationService();
    $this->userService = ContainerId::getUserService();
    $this->menuService = ContainerId::getMenuService();
    $this->boissonService = ContainerId::getBoissonService();
    $this->calculPrixService = new CalculPrixService;
    $this->affichageStatutService = new AffichageStatutService;
  }

  public function calculerPrixLivraison()
  {
    $adresseClient = $_POST['lieu_livraison']." ".$_POST['ville']." ".$_POST['code_postal'];
    try
    {
      $calculPrix = $this->calculPrixService->calculerPrixDeLivraison(ADRESSE_VG, $adresseClient);
      //echo json_encode($calculPrix);
      echo json_encode(['succes' => true, 'prix' => $calculPrix]);
    }catch(Exception $e){
      echo json_encode(['succes' => false, 'message' => $e->getMessage()]);
    }
  }

  public function creerCommande()
  {
    if(!isset($_SESSION['role_id'])){
      header('location: /connexion');
      exit;
    }
    $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE, ROLE_UTILISATEUR]);

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      $this->checkCsrfToken();

      // Je boucle sur les ids des menus que je vais recevoir
      // Et je recupere le nb_personne de chaque menu
      $dataMenus = [];
      foreach(($_POST['menu'] ?? []) as $index => $menuId){
        $dataMenus[] = [
          'menu_id' => (int) $menuId,
          'nb_personne_menu' => (int) $_POST['nb_personne_menu'][$index]
        ];
      }

      $dataPrestas = [];
      foreach(($_POST['prestation'] ?? []) as $prestaId){
        $prestaId = (int) $prestaId;
        if ($prestaId === '' || $prestaId <= 0) {
          continue;
        }
        $dataPrestas[] = [
          'prestation_id' => (int) $prestaId,
          'date_presta' => $_POST['date_livraison'],
          'adresse_presta' => $_POST['lieu_livraison'],
        ];
      }
      $prixTotalPresta = $_POST['prix_total_presta'];

      $dataBoissons = [];
      foreach(($_POST['boisson'] ?? []) as $index => $boissonId){
        $dataBoissons[] = [
          'boisson_id' => (int) $boissonId,
          'quantite' => (int) $_POST['quantite'][$index]
        ];
      }
      
      $dataUser = [
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'email' => $_POST['email'],
        'telephone' => $_POST['telephone'],
      ];

      $dataCommande = [
        'nb_personne' => $_POST['nb_personne'],
        'date_livraison' => $_POST['date_livraison'],
        'lieu_livraison' => $_POST['lieu_livraison'],
        'prix_livraison' => $_POST['prix_livraison'],
        'prix_total' => $_POST['prix_total'],
      ];

      $dataCommande = $this->formaterDonnees($dataCommande);
      $dataMenus = $this->formaterDonnees($dataMenus);
      $dataPrestas = $this->formaterDonnees($dataPrestas);
      $dataBoissons = $this->formaterDonnees($dataBoissons);


      $role = $_SESSION['role_id'];

      try{
        $dataCommande['user_id'] = (int) $_SESSION['user_id'];
        $commande = $this->commandeService->creerCommande($dataCommande, $dataMenus, 
        $dataPrestas, $dataBoissons, 
        $prixTotalPresta, $dataUser, 
        $role);

        $proprietaireCommande = $commande->getUserId();

        if(in_array($role, [ROLE_ADMIN, ROLE_EMPLOYE]) && $dataCommande['user_id'] !== $proprietaireCommande){
          $message = 'Commande passée, un mail de confirmation a été envoyé au client';
          $_SESSION['succes'] = $message;

          echo json_encode(['succes' => true, 'redirection' =>'/commandes']);
        }else{
          $message = 'Commande passée vous avez recus un mail de confirmation';
          $_SESSION['succes'] = $message;
          echo json_encode(['succes' => true, 'redirection' =>'/mesCommandes']);
        }
      }catch(Exception $e){
        echo json_encode(['succes' => false, 'message' => $e->getMessage()]);
      }
    }else{
      $role = $role = $_SESSION['role_id'];
      $userId = $_SESSION['user_id'];
      $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

      $prestations = $this->prestationService->afficherPrestation($role);
      $prestation = $this->prestationService->afficherPrestationParId($role);
      $prestationsParType = $this->prestationService->afficherPrestationParType();
      $menu = $this->menuService->afficherMenuParId($id);
      $menus = $this->menuService->afficherMenus($role);
      $boissons = $this->boissonService->afficherBoisson($role);
      $boisson = $id ? $this->boissonService->afficherBoissonParId($id) : null;
    
      $prixMenus = array_map(fn ($e) => $e->getPrixPersonne(), $menus);
      $prixMin = min($prixMenus);
      $prixMax = max($prixMenus);

      $modeCommande = $modeCommande ?? false;

      if($role === ROLE_UTILISATEUR){
        $user = $this->userService->afficheInfo($userId);
      }else{
       $user = null;
      }


      $this->render('pages/client/commandeMenu', [
        'user' => $user, 
        'menus' => $menus, 'menuChoisi' => $menu,
        'prestations' => $prestations, 'prestation' => $prestation,
        'prestationsParType' => $prestationsParType, 
        'boissons' => $boissons, 'boisson' => $boisson,
        'prixMin' => $prixMin, 'prixMax' => $prixMax,
        'role' => $role, 'modeCommande' => $modeCommande,
        'titre' => 'commande menu']);
    }
    }

    public function afficherCommandesEmploye(){
      $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE]);

      $role = $_SESSION['role_id'];

      $commandes = $this->commandeService->afficherCommandes($role);
      $statuts = [];
      foreach ($commandes as $commande) {
        $statuts[$commande->getCommandeId()] = $this->commandeService->afficherListeStatusCommandes($commande);
      }
      $statut = $this->afficheStatut($this->commandeService->afficherStatusCommandes());
      $listeStatuts = $this->commandeService->afficherStatusCommandes();
      $listePrestas = $this->prestationService->afficherPrestation($role);

      $this->render('pages/employe/commandes', [
        'commandes' => $commandes, 'listeStatuts' => $listeStatuts,
        'statuts' => $statuts, 'statut' => $statut,
        'listePrestas' => $listePrestas,
        'pageCommande' => true, 'pageFiltre' => false,
        'titre' => 'commandes'
      ]);
    }

    public function afficherMesCommandes(){
      $this->accesPage([ROLE_UTILISATEUR, ROLE_ADMIN, ROLE_EMPLOYE]);
      
      $userId = $_SESSION['user_id'];
      $role = $_SESSION['role_id'];

      try{
        $commandes = $this->commandeService->afficherCommandesUser($userId, $role);
        $statut = $this->afficheStatut($this->commandeService->afficherStatusCommandes());

        $this->render('pages/client/mesCommandes', ['commandes' => $commandes, 'statut' => $statut,
        'pageCommande' => false, 'pageFiltre' => false, 'titre' => 'mes commandes']);
      }catch(Exception $e){
        $_SESSION['erreur'] = $e->getMessage();
      }
    }

    private function afficheStatut(array $listeStatuts): array
    {
      $statut = [];
      foreach ($listeStatuts as $s) {
        $statutId = $s->getStatusId();
        $statut[$statutId] = $this->affichageStatutService->couleurStatutCommande($statutId);
      }
      return $statut;
    }

    public function afficherDetailsCommande(){
      $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE, ROLE_UTILISATEUR]);

      $commandeId = (int)$_GET['id'];
      $userId = $_SESSION['user_id'];
      $role = $_SESSION['role_id'];

      $commande = $this->commandeService->afficherDetailsCommande($commandeId, $userId, $role);
      $statut = $this->affichageStatutService->couleurStatutCommande($commande->getStatusId());
      $statutHistorique = $this->afficheStatut($commande->getCommandeStatut());
      
      $this->render('partials/detailCommande', ['commande' => $commande, 'statut' => $statut,
      'statutHistorique' => $statutHistorique]);
    }


  public function afficherDetailsCommandeApi(){
    $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE, ROLE_UTILISATEUR]);

    $commandeId = (int)$_GET['id'];
    $userId = $_SESSION['user_id'];
    $role = $_SESSION['role_id'];

    $commande = $this->commandeService->afficherDetailsCommande($commandeId, $userId, $role);

    try{
      echo json_encode(['succes' => true, 'commande' => $commande]);
    }catch(Exception $e){
      echo json_encode(['succes' => false, 'erreur' => $e->getMessage()]);
    }
  }

  public function afficherCommandeFiltre()
  {
    $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE]);

    $commandesFiltre = [];

    if (!empty($_GET['plat_boisson'])) {
        $commandesFiltre['plat_boisson'] = $_GET['plat_boisson'];
    }

    if (!empty($_GET['commande_user'])) {
        $commandesFiltre['commande_user'] = $_GET['commande_user'];
    }

    if (!empty($_GET['status_id'])) {
        $commandesFiltre['status_id'] = $_GET['status_id'];
    }

    if (!empty($_GET['presta_id'])) {
        $commandesFiltre['presta_id'] = $_GET['presta_id'];
    }

    if (!empty($_GET['date_debut'])) {
        $commandesFiltre['date_debut'] = $_GET['date_debut'];
    }

    if (!empty($_GET['date_fin'])) {
        $commandesFiltre['date_fin'] = $_GET['date_fin'];
    }

    $role = $_SESSION['role_id'];

    $commandes = $this->commandeService->afficherCommandesFiltre($commandesFiltre, $role);
    $statuts = [];
    foreach ($commandes as $commande) {
      $statuts[$commande->getCommandeId()] = $this->commandeService->afficherListeStatusCommandes($commande);
    }
    $statut = $this->afficheStatut($this->commandeService->afficherStatusCommandes());
    $listeStatuts = $this->commandeService->afficherStatusCommandes();
    $listePrestas = $this->prestationService->afficherPrestation($role);

    $this->render('partials/commandes', [
      'commandes' => $commandes, 'listeStatutsFiltre' => $listeStatuts,
      'statuts' => $statuts, 'statut' => $statut,
      'listePrestas' => $listePrestas, 'pageFiltre' => true,
      'pageCommande' => true, 'titre' => 'filtre commandes'
    ]);
  }

    public function modifierCommande()
    {
      $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE, ROLE_UTILISATEUR]);
      if($_SERVER['REQUEST_METHOD'] === 'POST'){
      $this->checkCsrfToken();

        $dataMenus = [];
        foreach($_POST['menu'] as $index => $menuId){
          $dataMenus[] = [
            'menu_id' => (int) $menuId,
            'nb_personne_menu' => (int) $_POST['nb_personne_menu'][$index]
          ];
        }

        $dataPrestas = [];
        foreach(($_POST['prestation'] ?? []) as $prestaId){
          $prestaId = (int) $prestaId;
          if ($prestaId === '' || $prestaId <= 0) {
            continue;
          }
          $dataPrestas[] = [
            'prestation_id' => (int) $prestaId,
            'date_presta' => $_POST['date_livraison'],
            'adresse_presta' => $_POST['lieu_livraison'],
          ];
        }
        $prixTotalPresta = $_POST['prix_total_presta'];

        $dataBoissons = [];
        foreach(($_POST['boisson'] ?? []) as $index => $boissonId){
          $dataBoissons[] = [
            'boisson_id' => (int) $boissonId,
            'quantite' => (int) $_POST['quantite'][$index]
          ];
        }

        $dataCommande = [
          'nb_personne' => $_POST['nb_personne'],
          'date_livraison' => $_POST['date_livraison'],
          'lieu_livraison' => $_POST['lieu_livraison'],
          'prix_livraison' => $_POST['prix_livraison'],
          'prix_total' => $_POST['prix_total'],
        ];
        

        $dataCommande = $this->formaterDonnees($dataCommande);
        $dataMenus = $this->formaterDonnees($dataMenus);
        $dataPrestas = $this->formaterDonnees($dataPrestas);
        $dataBoissons = $this->formaterDonnees($dataBoissons);

        $motif = $_POST['motif'] ?? null;
        if($motif) $this->formaterValeur($motif);

        try{
          $commandeId = (int) $_POST['id'];
          $roleId = (int) $_SESSION['role_id'];
          $this->commandeService->modifierCommande($commandeId, $roleId, $dataCommande, $dataMenus, $dataPrestas, $dataBoissons, $prixTotalPresta, $motif);

          if($roleId === ROLE_UTILISATEUR){
            $message = 'Commande modifier vous avez recus un mail de confirmation';
            $_SESSION['succes'] = $message;
            echo json_encode(['succes' => true, 'redirection' => '/mesCommandes']);
          }elseif($roleId === ROLE_EMPLOYE || $roleId === ROLE_ADMIN){
            $message = 'Commande modifier un mail a été envoyé au client';
            $_SESSION['succes'] = $message;
            echo json_encode(['succes' => true, 'redirection' => '/commandes']);
          }
        }catch(Exception $e){
          echo json_encode(['succes' => false, 'message' => $e->getMessage()]);
        }
      }else{
      $role = $role = $_SESSION['role_id'];
      $userId = (int) $_SESSION['user_id'];
      //$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
      $id = (int) $_GET['id'];
      
      $commande = $this->commandeService->afficherDetailsCommande($id, $userId, $role);
      $prestations = $this->prestationService->afficherPrestation($role);
      $prestation = $this->prestationService->afficherPrestationParId($role);
      $prestationsParType = $this->prestationService->afficherPrestationParType();
      $idsPrestaCommande = array_map(fn($id) => $id->getPrestation()->getPrestationId(), $commande->getCommandePrestations());

      
      $maxMenu = [];
      foreach($commande->getCommandeMenus() as $menu){
        $maxMenu[$menu->getMenu()->getMenuId()] = $menu->getNbPersonneMenu() + $menu->getMenu()->getStockDispo();
      }

      $maxBoisson = [];
      foreach($commande->getCommandeBoissons() as $boisson){
        $maxBoisson[$boisson->getBoisson()->getBoissonId()] = $boisson->getQuantite() + $boisson->getBoisson()->getStockBoisson();
      }
      
      $modeCommande = $modeCommande ?? false;

      if($role === ROLE_UTILISATEUR){
        $user = $this->userService->afficheInfo($userId);
      }else{
       $user = null;
      }

      $this->render('pages/modifierCommande', [
        'commande' => $commande, 'user' => $user, 
        'prestations' => $prestations, 
        'idsPrestaCommande' => $idsPrestaCommande,
        'prestation' => $prestation,
        'prestationsParType' => $prestationsParType, 
        'maxMenu' => $maxMenu, 'maxBoisson' => $maxBoisson,
        'role' => $role, 'modeCommande' => $modeCommande,
        'titre' => 'modification commande']);
        //$this->render('pages/modifierCommande', ['titre' => 'modification commande']);
      }
    }

    public function modifierStatusCommande()
    {
      $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE]);

      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('location: /');
        exit;
      }
      $this->checkCsrfToken();

      $commandeId = (int) $_POST['id'];
      $statut = (int)$_POST['status_id'];
      $role = $_SESSION['role_id'];

      try{
        $this->commandeService->modifierStatusCommande($commandeId, $statut, $role);
        echo json_encode(['succes' => true]);
      }catch(Exception $e){
        echo json_encode(['succes' => false, 'message' => $e->getMessage()]);
      }
    }
    
    public function annulerCommandeUser()
    {
      $this->accesPage([ROLE_UTILISATEUR, ROLE_ADMIN, ROLE_EMPLOYE]);
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('location: /');
        exit;
      }
      $this->checkCsrfToken();
  
      $commandeId = (int) $_POST['id'];
      $roleId = $_SESSION['role_id'];
      $userId = $_SESSION['user_id'];
      try{
        $this->commandeService->annulerCommande($commandeId, $roleId, $userId);
       $_SESSION['succes'] = 'Commande annulée';
        header('location: /mesCommandes');
        exit;
      }catch(Exception $e){
        $_SESSION['erreur'] = $e->getMessage();
        header('location: /mesCommandes');
        exit;
      }
    }

    public function annulerCommandeEmploye()
    {
      $this->accesPage([ROLE_ADMIN, ROLE_EMPLOYE]);
      if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('location: /');
        exit;
      }
      $this->checkCsrfToken();

      $commandeId = (int) $_POST['id'];
      $roleId = (int)$_SESSION['role_id'];
      $userId = $_SESSION['user_id'];
      $motif = $this->formaterValeur($_POST['motif']);
      try{
        $this->commandeService->annulerCommande($commandeId, $roleId, $userId, $motif);
       $_SESSION['succes'] = 'Commande annulée';
        header('location: /commandes');
        exit;
      }catch(Exception $e){
        $_SESSION['erreur'] = $e->getMessage();
        header('location: /commandes');
        exit;
      }
  }

}