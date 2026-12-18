<section class="panel narrow">
    <div class="kicker">Account access</div>
    <h1>Login</h1>
    <?php if ($selection): ?><p>Sign in as a customer to order <strong><?= e($selection['name']) ?></strong>.</p><?php endif ?>
    <form id="loginForm" method="post" action="?page=login<?= $selection ? '&amp;role=customer&amp;product='.$selection['id'] : '' ?>" novalidate>
        <?= csrf() ?>
        <label for="userCategory">User category</label>
        <select name="category" id="userCategory">
            <option value="">Choose your role</option>
            <?php foreach (WORKSPACES as $key=>$modules): ?>
                <option value="<?= $key ?>" <?= selected($category===$key) ?>><?= ucfirst($key) ?></option>
            <?php endforeach ?>
        </select>
        <span class="error-message" id="categoryError"><?= e($errors['category']) ?></span>
        <label for="email">Email</label>
        <input type="email" id="email" name="username" autocomplete="username" value="<?= e($email) ?>" placeholder="you@example.com">
        <span class="error-message" id="emailError"><?= e($errors['email']) ?></span>
        <label for="password">Password</label>
        <div class="password-box">
            <input type="password" name="password" id="password" autocomplete="current-password" placeholder="Enter your password">
            <button type="button" class="eye-btn" id="togglePassword">Show</button>
        </div>
        <span class="error-message" id="passwordError"><?= e($errors['password']) ?></span>
        <span id="passwordStrength" hidden></span>
        <label class="check"><input type="checkbox" name="remember" <?= checked(!empty($remembered)) ?>> Remember my role for 30 days</label>
        <div class="actions"><button>Login <?= icon('arrow') ?></button><a href="?page=register<?= $selection ? '&amp;role=customer&amp;product='.$selection['id'] : '' ?>" class="text-link">Register</a></div>
        <p id="successMessage" role="status"></p>
    </form>
    <details><summary>Local demo accounts</summary>
        <p>Use password <b>Curtain@123</b> with the matching role.</p>
        <?php foreach (WORKSPACES as $key=>$modules): ?><p><?= ucfirst($key) ?> · <?= $key ?>@curtain.test</p><?php endforeach ?>
    </details>
</section>
