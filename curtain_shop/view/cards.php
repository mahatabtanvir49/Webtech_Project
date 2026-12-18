<?php foreach ($products as $item):
    $url = '?page=product&id='.$item['id'];
?>
<article class="piece">
    <a class="piece-photo" href="<?= e($url) ?>" aria-label="View <?= e($item['name']) ?>">
        <img src="<?= e(Cover::product($item)) ?>" loading="lazy" alt="<?= e($item['name']) ?>">
        <?php if (!$item['stock']): ?><span class="sold-out">Out of stock</span><?php endif ?>
    </a>
    <div class="piece-info">
        <small><?= e($item['category'].' · '.$item['color']) ?></small>
        <h3><a href="<?= e($url) ?>"><?= e($item['name']) ?></a></h3>
        <p><b>Tk <?= number_format($item['price'],2) ?></b> · <?= (int)$item['stock'] ?> available</p>
        <a class="text-link" href="<?= e($url) ?>">View details <?= icon('arrow') ?></a>
    </div>
</article>
<?php endforeach ?>
<?php if (!$products): ?>
<div class="no-results">
    <h3>No curtains found</h3>
    <p>Try another category, name or color.</p>
    <a class="text-link" href="?page=catalog">Clear filters <?= icon('arrow') ?></a>
</div>
<?php endif ?>
