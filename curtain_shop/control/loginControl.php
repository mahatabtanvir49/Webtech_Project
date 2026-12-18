<?php
$remembered = $_COOKIE['MoonlightRole'] ?? '';
$category = $role ?: (is_string($remembered) && isset(WORKSPACES[$remembered]) ? $remembered : '');
$intent = positiveId(query('product'));
$selection = $intent && $category === 'customer' ? (new Catalog($pdo))->find($intent) : null;
$email = '';
$errors = ['email'=>'','password'=>'','category'=>''];
if (isFormSubmitted()) {
    $email = getInput('username');
    $category = getInput('category');
    $password = getPassword();
    $errors['email'] = validateEmail($email);
    $errors['password'] = validatePassword($password);
    if (!isset(WORKSPACES[$category])) {
        $errors['category'] = 'Select a user category.';
    }
    if (hasNoErrors($errors)) {
        try {
            $user = $accounts->login($email, $category, $password);
            session_regenerate_id(true);
            $_SESSION = ['uid'=>(int)$user['id'], 'token'=>bin2hex(random_bytes(32))];
            $expiry = isset($_POST['remember']) ? time() + 30*86400 : time()-3600;
            setcookie('MoonlightRole', $category, ['expires'=>$expiry] + $cookie);
            if ($category === 'customer' && $selection) {
                go($selection['stock'] ? '?page=form&module=orders&product='.$intent : '?page=product&id='.$intent);
            }
            go('?page=desk');
        } catch (DomainException $e) {
            $error = $e->getMessage();
        }
    }
}
render('login',compact('email','category','errors','remembered','selection'));
