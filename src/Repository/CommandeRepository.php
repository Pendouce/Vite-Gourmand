<?php

namespace App\Repository;

use App\Entity\Commande;
use App\Repository\CommandeBoissonRepository;
use PDO;

class CommandeRepository extends Repository
{
  public function __construct(
    private UserRepository $userRepository,
    private CommandeMenuRepository $commandeMenuRepository,
    private CommandePrestaRepository $commandePrestaRepository,
    private CommandeBoissonRepository $commandeBoissonRepository,
    private StatusRepository $statutRepository,
  ) {
    parent::__construct();
  }

  // Create 
  public function creerCommande(array $data)
  {
    $sql = 'INSERT INTO commande (
    nb_commande, date_commande, nb_personne, 
    date_livraison, lieu_livraison, prix_livraison, prix_total, user_id, status_id)
    VALUES (
    :nb_commande, :date_commande, :nb_personne, 
    :date_livraison, :lieu_livraison, :prix_livraison, :prix_total, :user_id, :status_id)
    ';

    $statement = $this->pdo->prepare($sql);
    $statement->execute($data);

    $data['commande_id'] = $this->pdo->lastInsertId();

    return Commande::creerEtHydrate($data);
  }

  // Read

  public function trouverCommandeParNb(int $nbCommande)
  {
    $sql = 'SELECT * FROM commande
    WHERE nb_commande = :nb_commande';

    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':nb_commande', $nbCommande, PDO::PARAM_INT);
    $statement->execute();

    $commande = $statement->fetch(PDO::FETCH_ASSOC);

    if($commande === false)
    {
      return false;
    }

    return Commande::creerEtHydrate($commande);
  }

  public function trouverCommande()
  {
    $sql = 'SELECT * FROM commande INNER JOIN status ON commande.status_id = status.status_id
    ORDER BY commande.status_id, commande.date_livraison';

    $statement = $this->pdo->prepare($sql);
    $statement->execute();

    $data = $statement->fetchAll(PDO::FETCH_ASSOC);
    $tabCommande = [];

    foreach($data as $commande){
      $tabCommande[] = $this->hydraterObjetCommande(Commande::creerEtHydrate($commande));
    }

    return $tabCommande;
  }

  public function trouverCommandeUser(int $userId)
  {
    $sql = 'SELECT * FROM commande INNER JOIN status ON commande.status_id = status.status_id
    WHERE user_id = :user_id ORDER BY commande.status_id, commande.date_livraison';

    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $statement->execute();

    $data = $statement->fetchAll(PDO::FETCH_ASSOC);
    $tabCommande = [];

    foreach($data as $commande){
      $tabCommande[] = $this->hydraterObjetCommande(Commande::creerEtHydrate($commande));
    }

    return $tabCommande;
  }


  public function trouverCommandeParId(int $id)
  {
    $sql = 'SELECT * FROM commande INNER JOIN status ON commande.status_id = status.status_id
    WHERE commande_id = :commande_id';

    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':commande_id', $id, PDO::PARAM_INT);
    $statement->execute();

    $commande = $statement->fetch(PDO::FETCH_ASSOC);

    if($commande === false)
    {
      return false;
    }

    return $this->hydraterObjetCommande(Commande::creerEtHydrate($commande));
  }

  public function trouverCommandeFiltre(array $filtres)
  {
    $condition = [];
    $params = [];

    $sql = 'SELECT DISTINCT commande.*, status.libelle FROM commande';
    $sql .= ' INNER JOIN status ON commande.status_id = status.status_id';

    if(!empty($filtres['plat_boisson'])){
      $sql .= ' INNER JOIN commande_menu ON commande_menu.commande_id = commande.commande_id';
      $sql .= ' INNER JOIN menu ON menu.menu_id = commande_menu.menu_id';
      $sql .= ' INNER JOIN menu_plat ON menu.menu_id = menu_plat.menu_id';
      $sql .= ' INNER JOIN plat ON plat.plat_id = menu_plat.plat_id';
      $sql .= ' LEFT JOIN commande_boisson ON commande_boisson.commande_id = commande.commande_id';
      $sql .= ' LEFT JOIN boisson ON boisson.boisson_id = commande_boisson.boisson_id';
      $condition[] = '(plat.titre LIKE :plat_titre OR boisson.nom_boisson LIKE :boisson)';
      $params[':plat_titre'] = '%' . $filtres['plat_boisson'] . '%';
      $params[':boisson'] = '%' . $filtres['plat_boisson'] . '%';
    }

    if(!empty($filtres['commande_user'])){
      $sql .= ' INNER JOIN user ON user.user_id = commande.user_id';

      // Je boucle sur le tableau de mots, pour chaque mot, j'ajoute une condition
      // qui le cherche dans le nom, le prenom ou le numero de commande.
      // L'index donne un nom de parametre unique a chaque mot.
      foreach($filtres['commande_user'] as $index => $mot){
        $condition[] = '(user.nom LIKE :mot_' . $index . ' OR user.prenom LIKE :mot_' . $index . ' OR nb_commande LIKE :mot_' . $index . ')';
        $params[':mot_' . $index] = '%' . $mot . '%';
      }
    }

    if(!empty($filtres['status_id'])){
      $this->ajouterFiltreMultiple('commande.status_id', (array) $filtres['status_id'], $condition);
    }

    if(!empty($filtres['presta_id'])){
      $sql .= ' LEFT JOIN commande_prestation ON commande_prestation.commande_id = commande.commande_id';
      $this->ajouterFiltreMultiple('commande_prestation.prestation_id', (array) $filtres['presta_id'], $condition);
    }

    if(!empty($filtres['date_debut']) && !empty( $filtres['date_fin'])){
      $condition[] = 'date_livraison BETWEEN :date_debut AND :date_fin';
      $params[':date_debut'] = $filtres['date_debut'];
      $params[':date_fin'] = $filtres['date_fin'];
    }elseif(!empty($filtres['date_debut'])){
      $condition[] = 'date_livraison >= :date_debut';
      $params[':date_debut'] = $filtres['date_debut'];

    }elseif(!empty($filtres['date_fin'])){
      $condition[] = 'date_livraison <= :date_fin';
      $params[':date_fin'] = $filtres['date_fin'];
    }

    if($condition){
      $sql .= " WHERE " .implode(" AND ", $condition);
    }

    $sql .= " ORDER BY commande.status_id, commande.date_livraison";

    $statement = $this->pdo->prepare($sql);
    $statement->execute($params);

    $data = $statement->fetchAll(PDO::FETCH_ASSOC);
    $tabCommande = [];

    foreach($data as $commande){
      $tabCommande[] = $this->hydraterObjetCommande(Commande::creerEtHydrate($commande));
    }

    return $tabCommande;
  }

  // Update

  public function modifierCommande(array $data)
  {
    $sql = 'UPDATE commande SET 
    nb_personne = :nb_personne, date_livraison = :date_livraison, lieu_livraison = :lieu_livraison,
     prix_livraison = :prix_livraison, prix_total = :prix_total
    WHERE commande_id = :commande_id';

    $statement = $this->pdo->prepare($sql);
    $statement->execute($data);
  }
  

  public function modifierStatusCommande(int $commandId, int $status)
  {
    $sql = 'UPDATE commande SET 
    status_id = :status_id
    WHERE commande_id = :commande_id';

    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':status_id', $status, PDO::PARAM_INT);
    $statement->bindValue(':commande_id', $commandId, PDO::PARAM_INT);
    $statement->execute();
  }

  private function hydraterObjetCommande(Commande $commande): Commande
  {
    $userCommande = $this->userRepository->trouveUtilisateurById($commande->getUserId());
    $menusCommande = $this->commandeMenuRepository->trouverMenuDeLaCommande($commande->getCommandeId());
    $boissonsCommande = $this->commandeBoissonRepository->trouverBoissonDeLaCommande($commande->getCommandeId());
    $prestasCommande = $this->commandePrestaRepository->trouverPrestaDeLaCommande($commande->getCommandeId());
    $historiqueStatutCommande = $this->statutRepository->trouverHistoriqueStatusDeLaCommande($commande->getCommandeId());
    $commande->setUser($userCommande);
    $commande->setCommandeMenus($menusCommande);
    $commande->setCommandeBoissons($boissonsCommande);
    $commande->setCommandePrestations($prestasCommande);
    $commande->setCommandeStatut($historiqueStatutCommande);

    return $commande;
  }
}