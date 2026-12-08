<?php

namespace App\Entity;

use DateTimeImmutable;

class CommandeStatus extends Entity
{
  private ?int $id = null;
  private ?int $commandeId = null;
  private ?int $statusId = null;
  private ?DateTimeImmutable $dateModif = null;
  protected ?string $libelle = null;

  /**
   * Get the value of id
   */
  public function getId(): ?int
  {
    return $this->id;
  }

  /**
   * Set the value of id
   */
  public function setId(?int $id): self
  {
    $this->id = $id;

    return $this;
  }

  /**
   * Get the value of commandeId
   */
  public function getCommandeId(): ?int
  {
    return $this->commandeId;
  }

  /**
   * Set the value of commandeId
   */
  public function setCommandeId(?int $commandeId): self
  {
    $this->commandeId = $commandeId;

    return $this;
  }

  /**
   * Get the value of statusId
   */
  public function getStatusId(): ?int
  {
    return $this->statusId;
  }

  /**
   * Set the value of statusId
   */
  public function setStatusId(?int $statusId): self
  {
    $this->statusId = $statusId;

    return $this;
  }

  /**
   * Get the value of dateModif
   */
  public function getDateModif(): ?DateTimeImmutable
  {
    return $this->dateModif;
  }

  /**
   * Set the value of dateModif
   */
  public function setDateModif(?DateTimeImmutable $dateModif): self
  {
    $this->dateModif = $dateModif;

    return $this;
  }

  /**
   * Get the value of libelle
   */
  public function getLibelle(): ?string
  {
    return $this->libelle;
  }

  /**
   * Set the value of libelle
   */
  public function setLibelle(?string $libelle): self
  {
    $this->libelle = $libelle;

    return $this;
  }
}
