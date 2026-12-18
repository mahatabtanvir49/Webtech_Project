<section class="intro">
    <div class="kicker">Curtain collection</div>
    <h1>Find your fabric</h1>
    <p>Browse by color and style. Prices are in Bangladeshi taka per panel.</p>
</section>
<form class="finder" method="get" id="finder">
    <input type="hidden" name="page" value="catalog">
    <label>Search
        <input name="q" type="search" placeholder="Name, category or color" value="<?= e($term) ?>" maxlength="90">
    </label>
    <label>Category
        <select name="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= selected($selectedCategory===$cat['id']) ?>><?= e($cat['name']) ?> (<?= $cat['items'] ?>)</option>
            <?php endforeach ?>
        </select>
    </label>
    <label>Sort by
        <select name="sort">
            <?php foreach ([''=>'Name A–Z','recent'=>'Newest first','low'=>'Price low to high','high'=>'Price high to low'] as $key=>$label): ?>
                <option value="<?= $key ?>" <?= selected($sort===$key) ?>><?= $label ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button><?= icon('search') ?> Search</button>
</form>
<div class="row found"><span id="matches" role="status"><?= count($products) ?> results</span><a href="?page=catalog">Clear filters</a></div>
<div class="grid catalog" id="collection">
    <?php require __DIR__.'/cards.php'; ?>
</div>
