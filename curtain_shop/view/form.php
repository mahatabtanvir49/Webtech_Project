<section class="panel">
    <div class="kicker"><?= TITLES[$module] ?></div>
    <h1><?= $id ? 'Edit':'Add' ?> <?= SINGULAR[$module] ?></h1>
    <?php if ($module==='orders' || $module==='sales'): ?>
        <p>Stock updates when you save. <?= $id ? 'The original unit price is kept for the same curtain. Your current quantity is already reserved.':'' ?></p>
    <?php endif ?>
    <form method="post" class="record-form" enctype="multipart/form-data">
        <?= csrf() ?>
        <?php $missing=false; foreach ($fields as $key=>[$label,$type,$limit]):
            $value = $row[$key] ?? '';
        ?>
            <label for="<?= $key ?>"><?= e($label) ?></label>
            <?php if (isset($choices[$key])): ?>
                <select name="<?= $key ?>" id="<?= $key ?>" required>
                    <option value="">Select an option</option>
                    <?php foreach ($choices[$key] as $k=>$text): ?>
                        <option value="<?= e($k) ?>" <?php if ($key==='product_id'): ?>data-price="<?= e($prices[$k] ?? '') ?>"<?php endif ?> <?= selected((string)$value===(string)$k) ?>><?= e(ucfirst($text)) ?></option>
                    <?php endforeach ?>
                </select>
                <?php if (!$choices[$key]): $missing=true; ?>
                    <p class="alert">No <?= e($limit) ?> available.
                    <?php if (in_array($limit,WORKSPACES[$actor['role']],true)): ?>
                        <a href="?page=form&amp;module=<?= $limit ?>">Add <?= SINGULAR[$limit] ?> first</a>
                    <?php else: ?>Ask the shop team to add one first.<?php endif ?></p>
                <?php endif ?>
            <?php elseif ($type==='textarea'): ?>
                <textarea name="<?= $key ?>" id="<?= $key ?>" rows="3" required maxlength="<?= $limit ?>"><?= e($value) ?></textarea>
            <?php else: ?>
                <input type="<?= $type==='money'?'number':$type ?>" name="<?= $key ?>" id="<?= $key ?>" required
                    <?php if ($type==='number' || $type==='money'): ?>
                        min="<?= $key==='stock'?0:($type==='money'?'0.01':1) ?>" max="<?= $limit ?>" step="<?= $type==='money'?'0.01':1 ?>"
                    <?php else: ?>maxlength="<?= $limit ?>"<?php endif ?>
                    <?php if ($type==='tel'): ?>pattern="[0-9]{11}"<?php endif ?>
                    <?php if ($type==='password'): ?>minlength="8" autocomplete="new-password"<?php else: ?> value="<?= e($value) ?>"<?php endif ?>>
            <?php endif ?>
        <?php endforeach ?>
        <?php if (isset($fields['product_id'])): ?>
            <output class="line-total" id="line-total" for="product_id quantity" hidden></output>
        <?php endif ?>
        <?php if (Cover::supports($module)): ?>
            <fieldset class="upload">
                <legend><?= $module==='products' ? 'Product photo' : 'Home page cover' ?> (optional)</legend>
                <?php $picture = $id ? Cover::uploaded($module,$id) : null; ?>
                <?php if ($picture): ?>
                    <img class="thumb" src="<?= e($picture) ?>" alt="Current photo">
                    <label class="check"><input type="checkbox" name="remove_photo"> Remove photo</label>
                <?php endif ?>
                <label for="cover"><?= $picture ? 'Replace photo' : 'Upload a photo' ?></label>
                <input type="file" name="cover" id="cover" accept="image/png,image/jpeg,image/webp">
                <small>JPG, PNG or WebP · up to 2 MB. A square image works best.</small>
            </fieldset>
        <?php endif ?>
        <div class="actions"><button <?= $missing?'disabled':'' ?>>Save <?= SINGULAR[$module] ?></button><a href="<?= e($back) ?>">Cancel</a></div>
    </form>
</section>
