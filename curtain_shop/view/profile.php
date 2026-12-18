<section class="panel">
    <div class="kicker">My account</div><h1>Profile</h1>
    <?php $person = $actor; require __DIR__.'/person.php'; ?>
    <details><summary>Change password</summary>
        <form method="post">
            <?= csrf() ?>
            <label for="current">Current password</label><input type="password" id="current" name="current" required autocomplete="current-password">
            <label for="new">New password (8–72 bytes)</label><input type="password" id="new" name="password" required minlength="8" autocomplete="new-password">
            <div class="actions"><button>Change password</button></div>
        </form>
    </details>
    <form id="switch" method="post" action="?page=logout" class="actions"><?= csrf() ?><button class="outline">Log out to switch roles</button><a href="?page=desk">Dashboard</a></form>
</section>
