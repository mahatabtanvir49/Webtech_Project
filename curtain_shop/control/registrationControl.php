<?php
// Registration rules adapted from the previous lab.
function isFormSubmitted(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/* Read a text field from POST  ->  isset() + trim() */
function getInput(string $key): string
{
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        return trim($_POST[$key]);
    }
    return '';
}

/* Read the password (NOT trimmed, spaces are part of a password) */
function getPassword(): string
{
    if (isset($_POST['password']) && is_string($_POST['password'])) {
        return $_POST['password'];
    }
    return '';
}

/* Read a checkbox group (name="something[]") from POST */
function getCheckboxes(string $key): array
{
    if (isset($_POST[$key]) && is_array($_POST[$key])) {
        return array_values(array_filter($_POST[$key], 'is_string'));
    }
    return [];
}

/* Safe output inside HTML (stops XSS) */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* Keep radio / checkbox state after a failed submit */
function checked(bool $condition): string
{
    return $condition ? 'checked' : '';
}

/* Keep select box state after a failed submit */
function selected(bool $condition): string
{
    return $condition ? 'selected' : '';
}

/* True when no field has an error */
function hasNoErrors(array $errors): bool
{
    return count(array_filter($errors)) === 0;
}

/* Save name + role in the session and go to the confirmation view */
function redirectToSuccess(string $role, string $name): void
{
    $_SESSION['registration_success'] = [
        'role' => $role,
        'name' => $name,
        'product' => $role === 'Customer' ? positiveId(query('product')) : 0,
    ];

    header('Location: ?page=success');
    exit;
}


/* =====================================================
   PART 2: COMMON VALIDATION FUNCTIONS
   (same rules as js/script.js)
   Each function returns an error message,
   or an empty string when the value is valid.
===================================================== */

/* Full Name, Branch Location, Preferred Color:
   only letters and spaces
   -> empty(), preg_match() */
function validateLetters(string $value, string $label): string
{
    if (empty($value)) {
        return "$label field is empty.";
    }
    if (!preg_match('/^[a-zA-Z ]+$/D', $value)) {
        return "$label can contain only letters.";
    }
    return '';
}

/* Email
   -> empty(), filter_var(), preg_match() */
function validateEmail(string $value): string
{
    if (empty($value)) {
        return 'Email field is empty.';
    }
    if (
        !filter_var($value, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $value)
    ) {
        return 'Enter a valid email address.';
    }
    return '';
}

/* Password: min 8 characters
   -> empty(), strlen() */
function validatePassword(string $value): string
{
    if (empty($value)) {
        return 'Password field is empty.';
    }
    if (strlen($value) > 72 || str_contains($value, "\0")) {
        return 'Passwords can be up to 72 bytes.';
    }
    if (strlen($value) < 8 || !preg_match('/^.{8,}$/usD', $value)) {
        return 'Password must contain at least 8 characters.';
    }
    return '';
}

/* Phone: exactly 11 digits
   -> empty(), ctype_digit(), strlen() */
function validatePhone(string $value): string
{
    if (empty($value)) {
        return 'Phone Number field is empty.';
    }
    if (!ctype_digit($value) || strlen($value) !== 11) {
        return 'Phone Number must contain exactly 11 digits.';
    }
    return '';
}

/* Employee ID: must have letters AND numbers, nothing else
   -> empty(), ctype_alnum(), ctype_alpha(), ctype_digit() */
function validateEmployeeId(string $value): string
{
    if (empty($value)) {
        return 'Employee ID field is empty.';
    }
    /* ctype_alnum  = only letters/numbers
       !ctype_alpha = not ONLY letters (so it has a number)
       !ctype_digit = not ONLY numbers (so it has a letter) */
    if (!ctype_alnum($value) || ctype_alpha($value) || ctype_digit($value)) {
        return 'Employee ID must contain letters and numbers.';
    }
    return '';
}

/* Address: required text
   -> empty() */
function validateRequired(string $value, string $label): string
{
    if (empty($value)) {
        return "$label field is empty.";
    }
    return '';
}

/* Experience: number between 0 and 50
   -> strlen(), is_numeric()
   (empty() is not used here because "0" years is a valid value) */
function validateExperience(string $value, string $label): string
{
    if (strlen($value) === 0) {
        return "$label field is empty.";
    }
    if (!is_numeric($value) || (float) $value < 0 || (float) $value > 50) {
        return 'Enter experience between 0 and 50 years.';
    }
    return '';
}

/* Select box or radio group: value must be one of the allowed options
   -> empty(), in_array() */
function validateChoice(string $value, array $allowed, string $message): string
{
    if (empty($value) || !in_array($value, $allowed, true)) {
        return $message;
    }
    return '';
}

/* Checkbox group: at least one, and every value must be allowed
   -> empty(), in_array() */
function validateCheckboxes(array $values, array $allowed, string $message): string
{
    if (empty($values)) {
        return $message;
    }
    foreach ($values as $value) {
        if (!in_array($value, $allowed, true)) {
            return 'Invalid option selected.';
        }
    }
    return '';
}

/* Profile Picture: must be an image (jpg, png, gif, webp), max 2 MB
   -> isset(), mime_content_type(), in_array() */
function validateProfilePicture(string $key): string
{
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] === UPLOAD_ERR_NO_FILE) {
        return 'Profile Picture is not selected.';
    }

    $file = $_FILES[$key];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'Profile Picture upload failed. Try again.';
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        return 'Profile Picture must be smaller than 2 MB.';
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (!in_array(mime_content_type($file['tmp_name']), $allowedTypes, true)
        || !@getimagesize($file['tmp_name'])) {
        return 'Profile Picture must be a JPG, PNG, GIF or WEBP image.';
    }

    return '';
}

/* Save the uploaded picture into Home_Page/uploads with a safe unique name */
function saveProfilePicture(string $key): ?string
{
    $uploadDir = __DIR__ . '/../uploads';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    $mime     = mime_content_type($_FILES[$key]['tmp_name']);
    $fileName = 'profile_' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];

    if (move_uploaded_file($_FILES[$key]['tmp_name'], "$uploadDir/$fileName")) {
        return $fileName;
    }
    return null;
}


/* =====================================================
   PART 3: ADMIN REGISTRATION
   ------------------------------------------------------
   Unique rules: Employee ID, Employment Type, Address,
                 Profile Picture, Admin Permissions, Confirmation
   Predefined PHP functions used:
       isset(), trim(), empty(), strlen(), preg_match(),
       filter_var(), ctype_alpha(), ctype_digit(), ctype_alnum(),
       in_array(), mime_content_type()
===================================================== */

function registerAdmin(): array
{
    $employmentOptions = ['full-time', 'part-time'];
    $permissionOptions = ['inventory', 'orders', 'customers', 'sales'];

    /* Old values (to refill the form after an error) */
    $old = [
        'fullname'     => '',
        'password'     => '',
        'email'        => '',
        'employee'     => '',
        'phone'        => '',
        'employment'   => '',
        'address'      => '',
        'permission'   => [],
        'confirmation' => false,
    ];

    $errors = [
        'fullname'     => '',
        'email'        => '',
        'password'     => '',
        'employee'     => '',
        'phone'        => '',
        'employment'   => '',
        'address'      => '',
        'profile'      => '',
        'permission'   => '',
        'confirmation' => '',
    ];

    if (isFormSubmitted()) {

        $old['fullname']     = getInput('fullname');
        $old['email']        = getInput('email');
        $old['employee']     = getInput('employee');
        $old['phone']        = getInput('phone');
        $old['employment']   = getInput('employment');
        $old['address']      = getInput('address');
        $old['permission']   = getCheckboxes('permission');
        $old['confirmation'] = isset($_POST['confirmation']);

        $password = getPassword();

        $errors['fullname']   = validateLetters($old['fullname'], 'Full Name');
        $errors['email']      = validateEmail($old['email']);
        $errors['password']   = validatePassword($password);
        $errors['employee']   = validateEmployeeId($old['employee']);
        $errors['phone']      = validatePhone($old['phone']);
        $errors['employment'] = validateChoice($old['employment'], $employmentOptions, 'Employment Type is not selected.');
        $errors['address']    = validateRequired($old['address'], 'Address');
        $errors['profile']    = validateProfilePicture('profile');
        $errors['permission'] = validateCheckboxes($old['permission'], $permissionOptions, 'Select at least one Admin Permission.');

        if (!$old['confirmation']) {
            $errors['confirmation'] = 'Please confirm the provided information.';
        }

        if (hasNoErrors($errors)) {
            try {
                storeRegistration('Admin', $old, $password);
            } catch (DomainException|PDOException $e) {
                $errors['form'] = friendly($e);
            }
        }
    }

    return [$old, $errors];
}


/* =====================================================
   PART 4: CUSTOMER REGISTRATION
   ------------------------------------------------------
   Unique rules: Delivery Address, Curtain Type, Preferred Color,
                 Installation Service, Service Preferences
   Predefined PHP functions used:
       isset(), trim(), empty(), strlen(), preg_match(),
       filter_var(), ctype_alpha(), ctype_digit(), in_array()
===================================================== */

function registerCustomer(): array
{
    $curtainOptions      = ['blackout', 'sheer', 'thermal', 'decorative'];
    $installationOptions = ['yes', 'no'];
    $preferenceOptions   = ['custom-design', 'home-delivery', 'measurement-service'];

    $old = [
        'fullname'     => '',
        'password'     => '',
        'email'        => '',
        'phone'        => '',
        'address'      => '',
        'curtain-type' => '',
        'color'        => '',
        'installation' => '',
        'preference'   => [],
    ];

    $errors = [
        'fullname'     => '',
        'email'        => '',
        'password'     => '',
        'phone'        => '',
        'address'      => '',
        'curtain-type' => '',
        'color'        => '',
        'installation' => '',
        'preference'   => '',
    ];

    if (isFormSubmitted()) {

        $old['fullname']     = getInput('fullname');
        $old['email']        = getInput('email');
        $old['phone']        = getInput('phone');
        $old['address']      = getInput('address');
        $old['curtain-type'] = getInput('curtain-type');
        $old['color']        = getInput('color');
        $old['installation'] = getInput('installation');
        $old['preference']   = getCheckboxes('customerPreference');

        $password = getPassword();

        $errors['fullname']     = validateLetters($old['fullname'], 'Full Name');
        $errors['email']        = validateEmail($old['email']);
        $errors['password']     = validatePassword($password);
        $errors['phone']        = validatePhone($old['phone']);
        $errors['address']      = validateRequired($old['address'], 'Delivery Address');
        $errors['curtain-type'] = validateChoice($old['curtain-type'], $curtainOptions, 'Please select a Curtain Type.');
        $errors['color']        = validateLetters($old['color'], 'Preferred Color');
        $errors['installation'] = validateChoice($old['installation'], $installationOptions, 'Please select Installation Service.');
        $errors['preference']   = validateCheckboxes($old['preference'], $preferenceOptions, 'Select at least one Service Preference.');

        if (hasNoErrors($errors)) {
            try {
                storeRegistration('Customer', $old, $password);
            } catch (DomainException|PDOException $e) {
                $errors['form'] = friendly($e);
            }
        }
    }

    return [$old, $errors];
}


/* =====================================================
   PART 5: MANAGER REGISTRATION
   ------------------------------------------------------
   Unique rules: Employee ID, Branch Location, Years of Experience,
                 Department, Work Shift, Management Responsibilities
   Predefined PHP functions used:
       isset(), trim(), empty(), strlen(), preg_match(),
       filter_var(), ctype_alpha(), ctype_digit(), ctype_alnum(),
       is_numeric(), in_array()
===================================================== */

function registerManager(): array
{
    $departmentOptions     = ['inventory', 'sales', 'orders', 'customer-service'];
    $shiftOptions          = ['morning', 'evening'];
    $responsibilityOptions = ['inventory', 'sales', 'orders', 'staff'];

    $old = [
        'fullname'       => '',
        'password'       => '',
        'email'          => '',
        'phone'          => '',
        'employee-id'    => '',
        'branch'         => '',
        'experience'     => '',
        'department'     => '',
        'shift'          => '',
        'responsibility' => [],
    ];

    $errors = [
        'fullname'       => '',
        'email'          => '',
        'password'       => '',
        'phone'          => '',
        'employee-id'    => '',
        'branch'         => '',
        'experience'     => '',
        'department'     => '',
        'shift'          => '',
        'responsibility' => '',
    ];

    if (isFormSubmitted()) {

        $old['fullname']       = getInput('fullname');
        $old['email']          = getInput('email');
        $old['phone']          = getInput('phone');
        $old['employee-id']    = getInput('employee-id');
        $old['branch']         = getInput('branch');
        $old['experience']     = getInput('experience');
        $old['department']     = getInput('department');
        $old['shift']          = getInput('managerShift');
        $old['responsibility'] = getCheckboxes('managerResponsibility');

        $password = getPassword();

        $errors['fullname']       = validateLetters($old['fullname'], 'Full Name');
        $errors['email']          = validateEmail($old['email']);
        $errors['password']       = validatePassword($password);
        $errors['phone']          = validatePhone($old['phone']);
        $errors['employee-id']    = validateEmployeeId($old['employee-id']);
        $errors['branch']         = validateLetters($old['branch'], 'Branch Location');
        $errors['experience']     = validateExperience($old['experience'], 'Years of Experience');
        $errors['department']     = validateChoice($old['department'], $departmentOptions, 'Please select a Department.');
        $errors['shift']          = validateChoice($old['shift'], $shiftOptions, 'Please select a Work Shift.');
        $errors['responsibility'] = validateCheckboxes($old['responsibility'], $responsibilityOptions, 'Select at least one Management Responsibility.');

        if (hasNoErrors($errors)) {
            try {
                storeRegistration('Manager', $old, $password);
            } catch (DomainException|PDOException $e) {
                $errors['form'] = friendly($e);
            }
        }
    }

    return [$old, $errors];
}


/* =====================================================
   PART 6: SELLER REGISTRATION
   ------------------------------------------------------
   Unique rules: Employee ID, Experience, Selling Section,
                 Work Shift, Seller Responsibilities
   Predefined PHP functions used:
       isset(), trim(), empty(), strlen(), preg_match(),
       filter_var(), ctype_alpha(), ctype_digit(), ctype_alnum(),
       is_numeric(), in_array()
===================================================== */

function registerSeller(): array
{
    $sectionOptions        = ['blackout', 'sheer', 'decorative', 'all'];
    $shiftOptions          = ['morning', 'evening'];
    $responsibilityOptions = ['sales', 'orders', 'billing', 'customer-service'];

    $old = [
        'fullname'        => '',
        'password'        => '',
        'email'           => '',
        'phone'           => '',
        'employee-id'     => '',
        'experience'      => '',
        'selling-section' => '',
        'shift'           => '',
        'responsibility'  => [],
    ];

    $errors = [
        'fullname'        => '',
        'email'           => '',
        'password'        => '',
        'phone'           => '',
        'employee-id'     => '',
        'experience'      => '',
        'selling-section' => '',
        'shift'           => '',
        'responsibility'  => '',
    ];

    if (isFormSubmitted()) {

        $old['fullname']        = getInput('fullname');
        $old['email']           = getInput('email');
        $old['phone']           = getInput('phone');
        $old['employee-id']     = getInput('employee-id');
        $old['experience']      = getInput('experience');
        $old['selling-section'] = getInput('selling-section');
        $old['shift']           = getInput('sellerShift');
        $old['responsibility']  = getCheckboxes('sellerResponsibility');

        $password = getPassword();

        $errors['fullname']        = validateLetters($old['fullname'], 'Full Name');
        $errors['email']           = validateEmail($old['email']);
        $errors['password']        = validatePassword($password);
        $errors['phone']           = validatePhone($old['phone']);
        $errors['employee-id']     = validateEmployeeId($old['employee-id']);
        $errors['experience']      = validateExperience($old['experience'], 'Experience');
        $errors['selling-section'] = validateChoice($old['selling-section'], $sectionOptions, 'Please select a Selling Section.');
        $errors['shift']           = validateChoice($old['shift'], $shiftOptions, 'Please select a Work Shift.');
        $errors['responsibility']  = validateCheckboxes($old['responsibility'], $responsibilityOptions, 'Select at least one Seller Responsibility.');

        if (hasNoErrors($errors)) {
            try {
                storeRegistration('Seller', $old, $password);
            } catch (DomainException|PDOException $e) {
                $errors['form'] = friendly($e);
            }
        }
    }

    return [$old, $errors];
}

function storeRegistration(string $role, array $old, string $password): void
{
    global $accounts;
    foreach ($old as $key => $value) {
        $max = match ($key) {
            'address' => 240, 'employee','employee-id' => 40, 'email'=>180, default=>100
        };
        if (is_string($value) && (!preg_match('//u', $value) || preg_match_all('/./us', $value) > $max)) {
            throw new DomainException("Check the length of $key (maximum $max characters).");
        }
        if (is_array($value) && count($value) > 4) {
            throw new DomainException('Check your selected options.');
        }
    }
    $photo = null;
    if ($role === 'Admin') {
        $photo = saveProfilePicture('profile');
        if (!$photo) {
            throw new DomainException('Cannot save the photo. Check uploads folder permissions.');
        }
    }
    try {
        $accounts->register(strtolower($role), $old, $password, $photo);
    } catch (Throwable $error) {
        if ($photo) {
            unlink(__DIR__.'/../uploads/'.$photo);
        }
        throw $error;
    }
    redirectToSuccess($role, $old['fullname']);
}
