<?php /** @var array $commandeRole @var string $csrfToken @var string $role */ ?>
<?php if($role === ROLE_ADMIN || $role === ROLE_EMPLOYE): ?>
  <div class="w-full flex flex-wrap justify-around pb-8">
      <?php foreach($commandeRole as $carte): ?>
        <div class="p-4">
          <a class="btn-form-dark px-6 sm:px-10  <?= $carte['classeActive'] ?>" href="<?= $carte['url'] ?>"><?= $carte['label'] ?></a>
        </div>
      <?php endforeach; ?>
    </div>
<?php endif; ?>