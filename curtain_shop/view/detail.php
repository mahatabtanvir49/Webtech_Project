<section class="panel">
    <div class="kicker"><?= TITLES[$module] ?></div>
    <h1><?= $page==='delete'?'Delete ':'' ?><?= ucfirst(SINGULAR[$module]) ?> #<?= $id ?><?= $page==='delete'?'?':'' ?></h1>
    <?php if (Cover::supports($module)): ?>
        <?php $preview = $module==='products' ? Cover::product($row) : Cover::category($id,$row['name']); ?>
        <img class="thumb" src="<?= e($preview) ?>" alt="Store preview">
        <a class="text-link" href="<?= $module==='products' ? '?page=product&amp;id=' : '?page=catalog&amp;category=' ?><?= $id ?>">View in collection <?= icon('arrow') ?></a>
    <?php endif ?>
    <?php if ($module==='users'): ?>
        <?php $person=$row; require __DIR__.'/person.php'; ?>
    <?php else: ?>
        <dl>
        <?php foreach ($row as $key=>$value):
            if ($key==='id' || in_array($key,['seller_id','customer_id','address_id','product_id','client_id','category_id','supplier_id'],true)) continue;
        ?>
            <dt><?= e(ucfirst(str_replace('_',' ',$key))) ?></dt><dd><?= in_array($key,['unit_price','total','price'])?'Tk ':'' ?><?= e($value) ?></dd>
        <?php endforeach ?>
        </dl>
    <?php endif ?>
    <?php if ($page==='delete'): ?>
        <p>This permanently removes the record. <?= in_array($module,['orders','sales'])?'Reserved panels will be returned to stock.':'' ?></p>
        <form method="post" class="actions"><?= csrf() ?><button class="destructive">Confirm delete</button><a href="<?= e($back) ?>">Cancel</a></form>
    <?php else: ?>
        <?php if ($module==='queue' && in_array($row['status'],['Pending','Confirmed'])): ?>
            <form method="post" action="?page=status&amp;module=queue&amp;id=<?= $id ?>" class="actions">
                <?= csrf() ?>
                <button name="status" value="<?= $row['status']==='Pending'?'Confirmed':'Delivered' ?>"><?= $row['status']==='Pending'?'Confirm order':'Mark delivered' ?></button>
                <button class="outline" name="status" value="Cancelled">Cancel order</button>
            </form>
        <?php endif ?>
        <div class="actions">
            <a href="<?= e($back) ?>" class="text-link">Back to <?= e(TITLES[$module]) ?></a>
            <?php if (in_array($module,['orders','sales','queue'])): ?><button class="outline" id="print">Print receipt</button><?php endif ?>
        </div>
    <?php endif ?>
</section>
