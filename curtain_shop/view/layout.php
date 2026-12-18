<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(ucfirst($page)) ?> · Moonlight Curtain Shop</title>
    <link rel="icon" type="image/png" href="assets/curtain_logo.png">
    <link rel="stylesheet" href="assets/style.css?v=2">
    <link rel="stylesheet" href="assets/store.css?v=2">
    <script defer src="assets/collection.js?v=2"></script>
    <script defer src="assets/script.js"></script>
    <script defer src="assets/shop.js?v=2"></script>
</head>
<body>
<header class="mast">
    <div class="wrap navbar">
        <a class="brand" href="index.php"><span class="mark"><img src="assets/curtain_logo.png" alt=""></span>
            <span>Moonlight<small>Curtain shop</small></span>
        </a>
        <?php if ($template !== 'setup'): ?>
        <nav aria-label="Main">
            <a href="index.php" class="<?= $page==='home'?'active':'' ?>">Home</a>
            <a href="?page=catalog" class="<?= in_array($page,['catalog','product'])?'active':'' ?>">Collection</a>
            <a href="<?= $page==='home' ? '' : 'index.php' ?>#categories">Categories</a>
            <a href="<?= $page==='home' ? '' : 'index.php' ?>#services">Services</a>
            <?php if ($actor): ?>
                <a href="?page=desk" class="<?= $page==='desk'?'active':'' ?>">Dashboard</a>
                <a href="?page=profile">Profile</a>
                <form method="post" action="?page=logout"><?= csrf() ?><button class="outline">Log out</button></form>
            <?php else: ?>
                <a href="?page=login" class="<?= $page==='login'?'active':'' ?>">Login</a>
                <a class="button compact" href="?page=register">Register <?= icon('arrow') ?></a>
            <?php endif ?>
        </nav>
        <?php endif ?>
    </div>
</header>
<main class="wrap">
    <?php if ($flash): ?><p class="notice" role="status"><?= e($flash) ?></p><?php endif ?>
    <?php if ($error): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif ?>
    <?php require __DIR__.'/'.$template.'.php'; ?>
</main>
<footer><div class="wrap">
    <span>Moonlight &nbsp; / &nbsp; Curtains, blinds &amp; poles</span>
    <?php if ($template!=='setup'): ?><a href="index.php#roles">Workspaces</a><?php endif ?>
    <span>Dhaka, Bangladesh</span>
</div></footer>
</body>
</html>
