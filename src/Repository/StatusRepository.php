<?php

namespace App\Repository;

use App\Entity\Status;
use PDO;

class StatusRepository extends Repository
{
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