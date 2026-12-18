<?php
$shop = new Shop($pdo, $actor);
$modules = WORKSPACES[$actor['role']];
$module = query('module') ?: $modules[0];
if (!in_array($module,$modules,true)) {
    throw new DomainException('This area is restricted to another user category.');
}
$back = '?page=desk&module='.$module;
$idText = query('id');
if ($idText !== '' && (!ctype_digit($idText) || (int)$idText < 1)) {
    throw new DomainException('Invalid record number.');
}
$id = (int)$idText;
if ($page === 'photo') {
    $person = $id === (int)$actor['id'] ? $actor : $shop->find('users',$id);
    $file = __DIR__.'/../uploads/'.basename($person['photo'] ?? '');
    if (!$person['photo'] || !is_file($file)) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: '.mime_content_type($file));
    readfile($file);
    exit;
}
if ($page === 'profile') {
    if (isFormSubmitted()) {
        if ($issue = validatePassword(getPassword())) {
            $error = $issue;
        } else {
            try {
                $accounts->changePassword($actor['id'],is_string($_POST['current'] ?? null) ? $_POST['current'] : '',getPassword());
                session_regenerate_id(true);
                go('?page=profile','Password updated.');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }
    }
    render('profile');
}

if ($page === 'search' || $page === 'desk') {
    $term = query('q');
    if (strlen($term) > 300) {
        throw new DomainException('Use a shorter search term.');
    }
    $statusFilter = $module === 'users' && in_array(query('status'),['Active','Pending','Disabled'],true)
        ? query('status') : '';
    $records = $shop->search($module,$term,0,$statusFilter);
    $columns = COLUMNS[$module];
    if ($ajax) {
        $visible = ['id'=>'ID'] + $columns;
        $rows = array_map(fn($record)=>array_intersect_key($record,$visible), $records);
        jsonResponse(['module'=>$module,'rows'=>$rows,'count'=>count($rows)]);
    }
    $stats = $shop->stats();
    render('desk',compact('records','columns','stats','module','modules','term','back','statusFilter'));
}

if ($page === 'status' && isFormSubmitted()) {
    $shop->advance($id,getInput('status'));
    go('?page=desk&module=queue','Order status updated.');
}
if ($page === 'detail' || $page === 'delete') {
    $row = $shop->find($module,$id);
    if ($module === 'queue' && $page === 'delete') {
        throw new DomainException('Use the order status controls.');
    }
    if ($page === 'delete' && isFormSubmitted()) {
        $shop->save($module,$id,[],true);
        go($back,ucfirst(SINGULAR[$module]).' deleted.');
    }
    if ($module !== 'users') {
        $row = $shop->search($module, '', $id)[0] ?? $row;
    }
    render('detail',compact('module','row','back','id'));
}
if ($page === 'form' && $module !== 'queue') {
    $row = $id ? $shop->find($module,$id) : [];
    if ($module === 'orders' && $id && $row['status'] !== 'Pending') {
        throw new DomainException('This order is no longer editable.');
    }
    $fields = fieldsFor($module,$id > 0);
    $choices = [];
    $prices = [];
    if (isset($fields['product_id'])) {
        foreach ((new Catalog($pdo))->products(0,'','') as $part) {
            // Keep the original price for a reservation edited without changing product.
            $same = $id && (int)$row['product_id'] === (int)$part['id'];
            $prices[$part['id']] = $same ? $row['unit_price'] : $part['price'];
        }
    }
    foreach ($fields as $key => [$label,$type,$options]) {
        if ($type === 'lookup') {
            $choices[$key] = $shop->choices($options);
        }
        if ($type === 'select') {
            $choices[$key] = array_combine($options,$options);
        }
    }
    if (!$id && isset($fields['product_id'])) {
        $row['product_id'] = query('product');
    }
    if (isFormSubmitted()) {
        try {
            $data = validateFields($fields,$choices);
            $image = Cover::supports($module) ? Cover::checkUpload($_FILES['cover'] ?? null) : null;
            $removePhoto = $id && isset($_POST['remove_photo']);
            if ($image && $removePhoto) {
                throw new DomainException('Choose either a replacement or Remove photo.');
            }
            $shop->save($module,$id,$data,false,$image,$removePhoto);
            go($back,ucfirst(SINGULAR[$module]).($id ? ' updated.' : ' created.'));
        } catch (DomainException|PDOException $e) {
            $error = friendly($e);
            foreach ($fields as $key => $spec) {
                $row[$key] = getInput($key);
            }
        }
    }
    render('form',compact('module','row','fields','choices','back','id','prices'));
}
go('?page=desk');
