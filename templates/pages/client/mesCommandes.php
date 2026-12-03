<?php require_once(APP_ROOT.'/templates/layouts/header.php');?>
<?php require_once(APP_ROOT.'/templates/layouts/pageBanner.php');?>
<?php require_once(APP_ROOT.'/templates/layouts/liensCarteCommande.php');?>

<?php /** @var int $role */ ?>
<?php /** @var object $commandes */ ?>
<?php /** @var string $statut */ ?>
<?php /** @var int $csrfToken */ ?>

<div class="contenue-page">

  <?php include(APP_ROOT.'/templates/partials/commandes.php');?>

</div>


<?php require_once(APP_ROOT.'/templates/layouts/footer.php');?>