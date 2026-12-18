<?php if (!$item): ?>
<section class="panel">
    <h1>Product unavailable</h1>
    <p>This curtain is no longer in the collection.</p>
    <a href="?page=catalog" class="button">Browse collection</a>
</section>
<?php else:
    $id = (int)$item['id'];
    $orderUrl = $actor ? '?page=form&module=orders&product='.$id : '?page=login&role=customer&product='.$id;
?>
<div class="crumb">
    <a href="?page=catalog">Collection</a> /
    <a href="?page=catalog&amp;category=<?= $item['category_id'] ?>"><?= e($item['category']) ?></a>
</div>
<section class="single">
    <figure>
        <img src="<?= e(Cover::product($item)) ?>" alt="<?= e($item['name']) ?>">
        <?php if (!Cover::uploaded('products',$id)): ?><figcaption>Illustrative image. Fabric and shade may vary.</figcaption><?php endif ?>
    </figure>
    <div class="single-info">
        <div class="kicker"><?= e($item['category']) ?></div>
        <h1><?= e($item['name']) ?></h1>
        <p class="cost">Tk <?= number_format($item['price'],2) ?> <small>per panel</small></p>
        <p><?= e($item['category_description']) ?></p>
        <dl>
            <dt>Color</dt><dd><?= e($item['color']) ?></dd>
            <dt>Stock</dt><dd><?= $item['stock'] ? $item['stock'].' available' : 'Out of stock' ?></dd>
        </dl>
        <div class="actions">
            <?php if ($item['stock'] && (!$actor || $actor['role']==='customer')): ?>
                <a class="button" href="<?= e($orderUrl) ?>">Order now <?= icon('arrow') ?></a>
            <?php elseif ($actor && $actor['role']==='manager'): ?>
                <a class="button" href="?page=form&amp;module=products&amp;id=<?= $id ?>">Edit product</a>
            <?php elseif ($actor && $actor['role']==='seller' && $item['stock']): ?>
                <a class="button" href="?page=form&amp;module=sales&amp;product=<?= $id ?>">Record sale</a>
            <?php endif ?>
            <a class="text-link" href="?page=catalog">View all curtains <?= icon('arrow') ?></a>
        </div>
        <details>
            <summary>How do I measure my window?</summary>
            <p>Measure the full track or pole width, then the distance from the hooks to the desired hem. Allow extra width for folds. For a custom fit, see <a href="index.php#services">our services</a>.</p>
        </details>
    </div>
</section>
<?php endif ?>
