<?php

namespace App\Repository;
use PDO;
use App\db\Mysql;

class Repository
{
  protected PDO $pdo;
  
  public function __construct() {
    $mysql = Mysql::getInstance();
    $this->pdo = $mysql->getPDO();
  }

  // Marque le début d’une transaction. Toutes les opérations suivantes en font partie.
  public function beginTransaction(): void
  {
    $this->pdo->beginTransaction();
  }

  // Vérifie si une transaction est actuellement active.
  public function inTransaction(): bool
  {
    return $this->pdo->inTransaction();
  }

  // Valide la transaction et rend toutes les modifications permanentes.
  public function commit(): void
  {
    $this->pdo->commit();
  }

  // Annule toutes les modifications effectuées pendant la transaction et restaure l’état précédent en cas d’erreur.
  public function rollBack(): void
  {
    $this->pdo->rollBack();
  }

  public function estRattache(string $table, string $colId, int $id): bool
  {
    $sql = 'SELECT COUNT(*) FROM '.$table.' WHERE '.$colId.' = :'.$colId;
    $statement = $this->pdo->prepare($sql);
    $statement->bindValue(':'.$colId, $id, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchColumn() > 0;
  }

  // Je m'assure que je n'envoie que des ints à la bdd
  // et j'ajoute la condition IN
  public function ajouterFiltreMultiple(string $colonne, array $ids, array &$conditions): void
  {
    $ids = array_map('intval', $ids);
    $conditions[] = $colonne . ' IN (' . implode(', ', $ids) . ')';
  }
}