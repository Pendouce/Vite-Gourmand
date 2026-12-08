<?php

namespace App\Factory;

use App\Repository\AllergeneRepository;
use App\Repository\AvisRepository;
use App\Repository\BoissonRepository;
use App\Repository\CommandeBoissonRepository;
use App\Repository\CommandeMenuRepository;
use App\Repository\CommandePrestaRepository;
use App\Repository\CommandeRepository;
use App\Repository\EquipeRepository;
use App\Repository\EvenementRepository;
use App\Repository\InformationVgRepository;
use App\Repository\MenuRepository;
use App\Repository\PlatRepository;
use App\Repository\PrestationRepository;
use App\Repository\RegimeRepository;
use App\Repository\StatusRepository;
use App\Repository\ThemeRepository;
use App\Repository\TypeDePlatRepository;
use App\Repository\TypeDePrestaRepository;
use App\Repository\UserRepository;
use App\Service\AvisService;
use App\Service\BoissonService;
use App\Service\CalculPrixService;
use App\Service\CalculStockService;
use App\Service\CommandeService;
use App\Service\EquipeService;
use App\Service\InfoVgService;
use App\Service\MailService;
use App\Service\MenuService;
use App\Service\NavService;
use App\Service\PlatService;
use App\Service\PrestationService;
use App\Service\TypeDePlatService;
use App\Service\TypeDePrestaService;
use App\Service\UploadService;
use App\Service\UserService;

class ContainerId
{
  public static function getUserService(): UserService
  {
    return new UserService(
      new UserRepository(),
      new MailService()
    );
  }

  public static function getPrestationService(): PrestationService
  {
    return new PrestationService(
      new PrestationRepository(),
      new CommandePrestaRepository()
    );
  }
  public static function getTypeDePrestaService(): TypeDePrestaService
  {
    return new TypeDePrestaService(
      new TypeDePrestaRepository()
    );
  }

  public static function getPlatService(): PlatService
  {
    return new PlatService(
      new PlatRepository(),
      new AllergeneRepository(),
      new MenuRepository()
    );
  }

  public static function getTypeDePlatService(): TypeDePlatService
  {
    return new TypeDePlatService(
      new TypeDePlatRepository()
    );
  }
  
  public static function getMenuService(): MenuService
  {
    return new MenuService(
      new MenuRepository (),
      new CommandeMenuRepository (),
      new RegimeRepository (),
      new EvenementRepository (),
      new ThemeRepository (),
      new PlatRepository (),
      self::getPlatService(),
      new CalculStockService ()
    );
  }

  public static function getCommandeService(): CommandeService
  {
    return new CommandeService(
      new CommandeRepository(
        new UserRepository(),
        new CommandeMenuRepository(),
        new CommandePrestaRepository(),
        new CommandeBoissonRepository(),
        new StatusRepository()
      ),
      new CommandePrestaRepository(),
      new CommandeMenuRepository(),
      new CommandeBoissonRepository(),
      new StatusRepository(),
      new MenuRepository(),
      new PrestationRepository(),
      new BoissonRepository(),
      new UserRepository(),
      self::getBoissonService(),
      new CalculPrixService(),
      new MailService(),
      self::getMenuService()
    );
  }

  public static function getBoissonService(): BoissonService
  {
    return new BoissonService(
      new BoissonRepository(),
      new CommandeBoissonRepository(),
      new CalculStockService()
    );
  }
  
  public static function getAvisService(): AvisService
  {
    return new AvisService(
      new AvisRepository(),
      new CommandeRepository(
        new UserRepository(),
        new CommandeMenuRepository(),
        new CommandePrestaRepository(),
        new CommandeBoissonRepository(),
        new StatusRepository()
      )
    );
  }

  public static function getInfoVgService(): InfoVgService
  {
    return new InfoVgService(
      new InformationVgRepository(),
    );
  }

  public static function getEquipeService(): EquipeService
  {
    return new EquipeService(
      new EquipeRepository(),
    );
  }

  public static function getUploadService(): UploadService
  {
    return new UploadService();
  }

  public static function getNavService(): NavService
  {
    return new NavService();
  }
  
  public static function getMailService(): MailService
  {
    return new MailService();
  }
}