<?php
$descriptions = [
    'admin'=>'Manage users, approvals and curtain categories.',
    'manager'=>'Track stock, suppliers and online orders.',
    'seller'=>'Record sales and manage client details.',
    'customer'=>'Order curtains and manage delivery addresses.'
];
?>
<div class="grid">
<?php foreach ($descriptions as $key=>$description):
    $target = $page === 'register' ? 'register' : 'login';
    $href = "?page=$target&role=$key";
    $locked = $actor && $actor['role'] !== $key;
    if ($actor) {
        $href = $locked ? '?page=profile#switch' : '?page=desk';
    }
?>
    <a class="role <?= $key ?>" href="<?= e($href) ?>">
        <div><span class="badge"><?= icon($key) ?></span><?= icon('arrow') ?></div>
        <h3><?= ucfirst($key) ?></h3>
        <p><?= e($description) ?></p>
        <?php if ($locked): ?><small>Log out to switch</small><?php endif ?>
    </a>
<?php endforeach ?>
</div>
