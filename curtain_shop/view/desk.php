<section class="intro row">
    <div><div class="kicker"><?= e(ucfirst($actor['role'])) ?> dashboard</div>
    <h1><?= e($actor['fullname']) ?></h1></div>
    <a class="text-link" href="?page=profile">My profile <?= icon('arrow') ?></a>
</section>
<div class="stats">
    <?php foreach ($stats as $label=>$value): ?>
        <div>
            <?php if ($label === 'Awaiting approval'): ?>
                <a class="pending-link" href="?page=desk&amp;module=users&amp;status=Pending">
                    <small>Awaiting approval <?= icon('arrow') ?></small><strong><?= e($value) ?></strong>
                </a>
            <?php else: ?>
                <small><?= e($label) ?></small><strong><?= e($value) ?></strong>
            <?php endif ?>
        </div>
    <?php endforeach ?>
</div>
<nav class="tabs" aria-label="Dashboard">
    <?php foreach ($modules as $name): ?>
        <a href="?page=desk&amp;module=<?= $name ?>" class="<?= $name===$module?'active':'' ?>"><?= TITLES[$name] ?></a>
    <?php endforeach ?>
</nav>
<section class="records">
    <div class="tools">
        <form method="get" class="search" id="record-search">
            <input type="hidden" name="page" value="desk">
            <input type="hidden" name="module" value="<?= $module ?>">
            <input id="search" name="q" type="search" maxlength="90" aria-label="Search records" placeholder="Search <?= strtolower(TITLES[$module]) ?>…" value="<?= e($term) ?>">
            <button aria-label="Search"><?= icon('search') ?></button>
        </form>
        <?php if ($module==='users'): ?>
            <select id="status-list" name="status" form="record-search" aria-label="Filter accounts by status">
                <option value="">All statuses</option>
                <?php foreach (['Active','Pending','Disabled'] as $choice): ?>
                    <option <?= selected($choice===$statusFilter) ?>><?= $choice ?></option>
                <?php endforeach ?>
            </select>
        <?php endif ?>
        <?php if ($module!=='queue'): ?><a class="button compact" href="?page=form&amp;module=<?= $module ?>"><?= icon('plus') ?> Add <?= SINGULAR[$module] ?></a><?php endif ?>
    </div>
    <div class="scroll">
        <table id="results" data-module="<?= $module ?>">
            <thead><tr><th data-key="id">ID</th>
            <?php foreach ($columns as $key=>$label): ?><th data-key="<?= $key ?>"><?= e($label) ?></th><?php endforeach ?>
            <th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($records as $record):
                $link = '&amp;module='.$module.'&amp;id='.$record['id'];
                $mutable = $module!=='queue' && ($module!=='orders' || $record['status']==='Pending');
            ?>
                <tr>
                    <td>#<?= $record['id'] ?></td>
                    <?php foreach ($columns as $key=>$label): ?>
                        <td><?php if ($key==='status'): ?><span class="pill <?= e($record[$key]) ?>"><?= e($record[$key]) ?></span>
                            <?php else: ?><?= e($record[$key]) ?><?php endif ?></td>
                    <?php endforeach ?>
                    <td><div class="links">
                        <a href="?page=detail<?= $link ?>"><?= $module==='queue'?'Manage':'View' ?></a>
                        <?php if ($mutable): ?>
                            <a href="?page=form<?= $link ?>">Edit</a>
                            <a class="danger" href="?page=delete<?= $link ?>">Delete</a>
                        <?php endif ?>
                    </div></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <p id="count" role="status"><?= count($records) ? count($records).' records' : 'No matching records.' ?></p>
</section>
