<section class="panel">
    <div class="kicker">First visit</div>
    <h1>Set up Moonlight</h1>
    <?php if ($problem): ?>
        <p class="alert"><?= e($problem) ?></p>
        <a class="button" href="index.php">Retry connection</a>
    <?php else: ?>
        <p>Create the shop database, sample products and four local demo accounts. Existing tables will not be dropped.</p>
        <form method="post" action="?page=setup">
            <?= csrf() ?>
            <button>Set up database <?= icon('arrow') ?></button>
        </form>
        <p>Alternatively, import <strong>database/curtain_shop.sql</strong> in phpMyAdmin and reload this page.</p>
    <?php endif ?>
</section>
