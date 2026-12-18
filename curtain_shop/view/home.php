<section class="showroom" aria-labelledby="headline">
    <img src="assets/store/interior.webp" alt="Sunlight falling through floor-length linen curtains into a living room" fetchpriority="high">
    <div class="story">
        <div class="kicker">Moonlight curtains</div>
        <h1 id="headline">A softer light<br><em>for every room.</em></h1>
        <p>Find the right balance of sunlight and privacy, from airy sheers to rich blackout curtains.</p>
        <div class="actions">
            <a class="button" href="?page=catalog">Explore collection <?= icon('arrow') ?></a>
            <?php if ($actor): ?>
                <a class="text-link" href="?page=desk">My dashboard <?= icon('arrow') ?></a>
            <?php else: ?>
                <a class="text-link" href="#roles">Choose your role <?= icon('down') ?></a>
            <?php endif ?>
        </div>
    </div>
</section>

<section class="store-section" id="categories">
    <div class="row section-heading">
        <h2>Shop by category</h2>
        <a class="text-link" href="?page=catalog">View all curtains <?= icon('arrow') ?></a>
    </div>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="?page=catalog&amp;category=<?= $cat['id'] ?>" class="category-tile">
                <img src="<?= e(Cover::category($cat['id'],$cat['name'])) ?>" alt="">
                <div class="tile-title">
                    <div><h3><?= e($cat['name']) ?></h3>
                        <span><?= $cat['items'] ?> <?= $cat['items']==1 ? 'style' : 'styles' ?></span>
                    </div>
                    <span class="circle"><?= icon('arrow') ?></span>
                </div>
            </a>
        <?php endforeach ?>
    </div>
    <?php if (!$categories): ?><p>Our collection is being updated. Please check back soon.</p><?php endif ?>
</section>

<section class="store-section service-block" id="services">
    <img loading="lazy" src="assets/store/studio.webp" alt="A selection of fabrics with a measuring tape and tailor’s shears">
    <div class="service-info">
        <div class="kicker">Our services</div>
        <h2>From measuring to fitting</h2>
        <ul class="service-list">
            <li><?= icon('ruler') ?><div><h3>Home measurement</h3><p>We measure your windows and advise on panel width and length.</p></div></li>
            <li><?= icon('scissors') ?><div><h3>Custom tailoring</h3><p>Choose the fabric, pleats and finish for your made-to-measure curtains.</p></div></li>
            <li><?= icon('delivery') ?><div><h3>Delivery &amp; installation</h3><p>We deliver to your home, fit the rods and hang each panel.</p></div></li>
        </ul>
    </div>
</section>

<?php if ($products): ?>
<section class="store-section" id="arrivals">
    <div class="row section-heading">
        <h2>New arrivals</h2>
        <a class="text-link" href="?page=catalog&amp;sort=recent">See all <?= icon('arrow') ?></a>
    </div>
    <div class="grid catalog"><?php require __DIR__.'/cards.php'; ?></div>
</section>
<?php endif ?>

<section class="store-section workspaces" id="roles">
    <div class="row section-heading"><h2>Choose your workspace</h2></div>
    <?php require __DIR__.'/roles.php'; ?>
</section>
