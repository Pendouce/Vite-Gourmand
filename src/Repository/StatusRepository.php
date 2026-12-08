<?php

namespace App\Repository;

use App\Entity\CommandeStatus;
use App\Entity\Status;
use PDO;

class StatusRepository extends Repository
{
  public function creerHistoriqueStatusDeLaCommande(int $commandeId, int $statutId, string $date): void
  {
    $sql = 'INSERT INTO commande_status (commande_id, status_id, date_modif) VALUES (:commande_id, :status_id, :date_modif)';

    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':commande_id', $commandeId, PDO::PARAM_INT);
    $statement->bindValue(':status_id', $statutId, PDO::PARAM_INT);
    $statement->bindValue(':date_modif', $date, PDO::PARAM_STR);
    $statement->execute();
  }

  public function trouverStatus()
  {
    $sql = 'SELECT * FROM status';

    $statement = $this->pdo->prepare($sql);
    $statement->execute();

    $data = $statement->fetchAll(PDO::FETCH_ASSOC);
    $tabStatus = [];

    foreach($data as $status){
      $tabStatus[] = Status::creerEtHydrate($status);
    }

    return $tabStatus;
  }

  public function trouverHistoriqueStatusDeLaCommande(int $commandeId)
  {
    $sql = 'SELECT commande_status.*, status.*
    FROM commande_status INNER JOIN status ON commande_status.status_id = status.status_id
    WHERE commande_status.commande_id = :commande_id 
    ORDER BY commande_status.date_modif, commande_status.id';
  
    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':commande_id', $commandeId, PDO::PARAM_INT);
    $statement->execute();

    $data = $statement->fetchAll(PDO::FETCH_ASSOC);
    $tabStatus = [];

    foreach($data as $status){
      $tabStatus[] = CommandeStatus::creerEtHydrate($status);
    }

    return $tabStatus;
  }

  public function trouverStatutParId(int $statutId)
  {
    $sql = 'SELECT * FROM status WHERE status_id = :status_id';

    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':status_id', $statutId, PDO::PARAM_INT);
    $statement->execute();

    $statut = $statement->fetch(PDO::FETCH_ASSOC);

    if ($statut == false) {
      return false;
    }

    return Status::creerEtHydrate($statut);
  }
}