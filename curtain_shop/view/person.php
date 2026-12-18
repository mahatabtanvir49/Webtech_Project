<?php if ($person['photo']): ?><img class="avatar" src="?page=photo&amp;id=<?= $person['id'] ?>" alt="Profile picture"><?php endif ?>
<dl>
<?php foreach (['fullname','email','role','status','phone','employee_id'] as $key): ?>
    <?php if (isset($person[$key])): ?><dt><?= e(ucfirst(str_replace('_',' ',$key))) ?></dt><dd><?= e($person[$key]) ?></dd><?php endif ?>
<?php endforeach ?>
<?php foreach (json_decode($person['details'],true) ?: [] as $key=>$value): ?>
    <dt><?= e(ucfirst(str_replace('-',' ',$key))) ?></dt>
    <dd><?= e(is_array($value) ? implode(', ',$value) : ($value===true?'Yes':$value)) ?></dd>
<?php endforeach ?>
</dl>
