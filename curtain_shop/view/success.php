<section class="panel">
    <div class="kicker"><?= e($registration['role']) ?> registration</div>
    <h1>Thank you, <?= e($registration['name']) ?>.</h1>
    <p><?= $registration['role']==='Customer'?'Your account is active. Sign in to place your first order.':'Your registration is pending. A shop admin can activate it in Dashboard → Users → Edit.' ?></p>
    <a class="button" href="?page=login&amp;role=<?= strtolower($registration['role']) ?><?= !empty($registration['product']) ? '&amp;product='.(int)$registration['product'] : '' ?>">Go to login <?= icon('arrow') ?></a>
</section>
