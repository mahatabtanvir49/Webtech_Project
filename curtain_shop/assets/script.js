/* =================================
   CURTAIN SHOP - LOGIN AND REGISTRATION
   Used by all the .php pages.
   - JavaScript validation for Login + 4 Registration forms
   - Show / Hide password button
   - Live password strength text
   After JS validation passes, the form is sent to its
   "action" page, where PHP validates everything again.
================================= */

/* =================================
   SHOW / HIDE PASSWORD (all pages)
   One handler for every Show/Hide button:
   .eye-btn, .admin-eye-btn, .customer-eye-btn,
   .manager-eye-btn, .seller-eye-btn
   It is placed first in this file and listens on the
   whole document, so it keeps working even if some
   other part of this file has a problem.
================================= */

document.addEventListener("click", function (event) {

    let button = event.target.closest(
        ".eye-btn, .admin-eye-btn, .customer-eye-btn, .manager-eye-btn, .seller-eye-btn"
    );

    if (!button) {
        return;
    }

    /* The password input is inside the same box as the button */
    let passwordField = button.parentElement.querySelector("input");

    if (!passwordField) {
        return;
    }

    event.preventDefault();

    if (passwordField.type === "password") {
        passwordField.type = "text";
        button.textContent = "Hide";
    } else {
        passwordField.type = "password";
        button.textContent = "Show";
    }

    /* Keep the cursor in the password box */
    passwordField.focus();
});

/* =================================
   LOGIN PAGE
================================= */

let loginForm = document.getElementById("loginForm");

/* Run Login JS only on Login Page */
if (loginForm) {

    let emailInput = document.getElementById("email");
    let passwordInput = document.getElementById("password");
    let emailError = document.getElementById("emailError");
    let passwordError = document.getElementById("passwordError");
    let passwordStrength = document.getElementById("passwordStrength");
    let successMessage = document.getElementById("successMessage");
    let userCategory = document.getElementById("userCategory");
    let categoryError = document.getElementById("categoryError");

    /* =================================
       Login User Category Validation
    ================================= */

    function validateCategory() {

        if (userCategory.value === "") {
            categoryError.innerHTML = "Please select a User Category.";
            return false;
        }

        categoryError.innerHTML = "";
        return true;
    }

    /* =================================
       Login Email Validation
    ================================= */

    function validateEmail() {

        let email = emailInput.value.trim();
        let emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (email === "") {
            emailError.innerHTML = "Email cannot be empty.";
            return false;
        }

        if (!emailPattern.test(email)) {
            emailError.innerHTML = "Enter a valid email address.";
            return false;
        }

        emailError.innerHTML = "";
        return true;
    }

    /* =================================
       Login Password Validation
    ================================= */

    function validatePassword() {

        let password = passwordInput.value;

        if (password === "") {
            passwordError.innerHTML = "Password cannot be empty.";
            return false;
        }

        if (Array.from(password).length < 8) {
            passwordError.innerHTML = "Password must contain at least 8 characters.";
            return false;
        }

        passwordError.innerHTML = "";
        return true;
    }

    /* =================================
       Login Password Strength
    ================================= */

    function checkPasswordStrength() {

        let password = passwordInput.value;

        let hasNumber = /[0-9]/.test(password);
        let hasSpecial = /[!@#$%^&*]/.test(password);
        let hasUppercase = /[A-Z]/.test(password);
        let hasLowercase = /[a-z]/.test(password);

        if (password === "") {
            passwordStrength.innerHTML = "";
            passwordStrength.className = "password-strength";
            return;
        }

        if (Array.from(password).length < 8 || !hasNumber) {
            passwordStrength.innerHTML = "Weak Password";
            passwordStrength.className = "password-strength weak";
            return;
        }

        if (hasNumber && hasSpecial && hasUppercase && hasLowercase) {
            passwordStrength.innerHTML = "Strong Password";
            passwordStrength.className = "password-strength strong";
            return;
        }

        passwordStrength.innerHTML = "Medium Password";
        passwordStrength.className = "password-strength medium";
    }

    /* Password Input */

    passwordInput.addEventListener("input", function () {
        checkPasswordStrength();
        passwordError.innerHTML = "";
        successMessage.innerHTML = "";
    });

    /* Email Input */

    emailInput.addEventListener("input", function () {
        emailError.innerHTML = "";
        successMessage.innerHTML = "";
    });

    /* User Category Change */

    userCategory.addEventListener("change", function () {
        categoryError.innerHTML = "";
        successMessage.innerHTML = "";
    });

    /* Login Form Submit */

    loginForm.addEventListener("submit", function (event) {

        event.preventDefault();

        let emailValid = validateEmail();
        let passwordValid = validatePassword();
        let categoryValid = validateCategory();

        if (emailValid && passwordValid && categoryValid) {
            successMessage.textContent = "Checking…";
            loginForm.submit();
        } else {
            successMessage.innerHTML = "";
        }

    });
}

/* =================================
   ADMIN REGISTRATION PAGE
================================= */

let adminForm = document.getElementById("adminForm");

/* Run Admin JS only on Admin Page */
if (adminForm) {

    /* =================================
       Admin Form Elements
    ================================= */

    let adminName = document.getElementById("fullname");
    let adminEmail = document.getElementById("adminEmail");
    let adminPassword = document.getElementById("adminPassword");
    let employee = document.getElementById("employee");
    let adminPhone = document.getElementById("adminPhone");
    let adminAddress = document.getElementById("adminAddress");
    let profile = document.getElementById("profile");
    let confirmation = document.getElementById("confirmation");

    /* =================================
       Error Elements
    ================================= */

    let nameError = document.getElementById("nameError");
    let adminEmailError = document.getElementById("adminEmailError");
    let adminPasswordError = document.getElementById("adminPasswordError");
    let employeeError = document.getElementById("employeeError");
    let phoneError = document.getElementById("phoneError");
    let employmentError = document.getElementById("employmentError");
    let addressError = document.getElementById("addressError");
    let profileError = document.getElementById("profileError");
    let permissionError = document.getElementById("permissionError");
    let confirmationError = document.getElementById("confirmationError");
    let adminPasswordStrength = document.getElementById("adminPasswordStrength");
    let adminSuccessMessage = document.getElementById("adminSuccessMessage");

    /* =================================
       Full Name Validation
    ================================= */

    function validateAdminName() {

        let name = adminName.value.trim();
        let namePattern = /^[A-Za-z ]+$/;

        if (name === "") {
            nameError.innerHTML = "Full Name field is empty.";
            return false;
        }

        if (!namePattern.test(name)) {
            nameError.innerHTML = "Full Name can contain only letters.";
            return false;
        }

        nameError.innerHTML = "";
        return true;
    }

    /* =================================
       Admin Email Validation
    ================================= */

    function validateAdminEmail() {

        let email = adminEmail.value.trim();
        let emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (email === "") {
            adminEmailError.innerHTML = "Email field is empty.";
            return false;
        }

        if (!emailPattern.test(email)) {
            adminEmailError.innerHTML = "Enter a valid email address.";
            return false;
        }

        adminEmailError.innerHTML = "";
        return true;
    }

    /* =================================
       Admin Password Validation
    ================================= */

    function validateAdminPassword() {

        let password = adminPassword.value;

        if (password === "") {
            adminPasswordError.innerHTML = "Password field is empty.";
            return false;
        }

        if (Array.from(password).length < 8) {
            adminPasswordError.innerHTML = "Password must contain at least 8 characters.";
            return false;
        }

        adminPasswordError.innerHTML = "";
        return true;
    }

    /* =================================
       Admin Password Strength
    ================================= */

    function checkAdminPasswordStrength() {

        let password = adminPassword.value;

        let hasNumber = /[0-9]/.test(password);
        let hasSpecial = /[!@#$%^&*]/.test(password);
        let hasUppercase = /[A-Z]/.test(password);
        let hasLowercase = /[a-z]/.test(password);

        if (password === "") {
            adminPasswordStrength.innerHTML = "";
            adminPasswordStrength.className = "password-strength";
            return;
        }

        /* Weak */
        if (Array.from(password).length < 8 || !hasNumber) {
            adminPasswordStrength.innerHTML = "Weak Password";
            adminPasswordStrength.className = "password-strength weak";
            return;
        }

        /* Strong */
        if (hasNumber && hasSpecial && hasUppercase && hasLowercase) {
            adminPasswordStrength.innerHTML = "Strong Password";
            adminPasswordStrength.className = "password-strength strong";
            return;
        }

        /* Medium */
        adminPasswordStrength.innerHTML = "Medium Password";
        adminPasswordStrength.className = "password-strength medium";
    }

    /* =================================
       Employee ID Validation
    ================================= */

    function validateEmployee() {

        let employeeValue = employee.value.trim();
        let employeePattern = /^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/;

        if (employeeValue === "") {
            employeeError.innerHTML = "Employee ID field is empty.";
            return false;
        }

        if (!employeePattern.test(employeeValue)) {
            employeeError.innerHTML = "Employee ID must contain letters and numbers.";
            return false;
        }

        employeeError.innerHTML = "";
        return true;
    }

    /* =================================
       Phone Validation
    ================================= */

    function validateAdminPhone() {

        let phoneValue = adminPhone.value.trim();
        let phonePattern = /^[0-9]{11}$/;

        if (phoneValue === "") {
            phoneError.innerHTML = "Phone Number field is empty.";
            return false;
        }

        if (!phonePattern.test(phoneValue)) {
            phoneError.innerHTML = "Phone Number must contain exactly 11 digits.";
            return false;
        }

        phoneError.innerHTML = "";
        return true;
    }

    /* =================================
       Employment Type Validation
    ================================= */

    function validateEmployment() {

        let employment = adminForm.querySelector('input[name="employment"]:checked');

        if (!employment) {
            employmentError.innerHTML = "Employment Type is not selected.";
            return false;
        }

        employmentError.innerHTML = "";
        return true;
    }

    /* =================================
       Address Validation
    ================================= */

    function validateAdminAddress() {

        let addressValue = adminAddress.value.trim();

        if (addressValue === "") {
            addressError.innerHTML = "Address field is empty.";
            return false;
        }

        addressError.innerHTML = "";
        return true;
    }

    /* =================================
       Profile Picture Validation
    ================================= */

    function validateProfile() {

        if (profile.files.length === 0) {
            profileError.innerHTML = "Profile Picture is not selected.";
            return false;
        }

        let picture = profile.files[0];
        let allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];

        if (allowedTypes.indexOf(picture.type) === -1) {
            profileError.innerHTML = "Profile Picture must be a JPG, PNG, GIF or WEBP image.";
            return false;
        }

        if (picture.size > 2 * 1024 * 1024) {
            profileError.innerHTML = "Profile Picture must be smaller than 2 MB.";
            return false;
        }

        profileError.innerHTML = "";
        return true;
    }

    /* =================================
       Permission Validation
    ================================= */

    function validatePermission() {

        /* .html page uses name="permission", .php page uses name="permission[]" */
        let permission = adminForm.querySelector('input[name="permission"]:checked, input[name="permission[]"]:checked');

        if (!permission) {
            permissionError.innerHTML = "Select at least one Admin Permission.";
            return false;
        }

        permissionError.innerHTML = "";
        return true;
    }

    /* =================================
       Confirmation Validation
    ================================= */

    function validateConfirmation() {

        if (!confirmation.checked) {
            confirmationError.innerHTML = "Please confirm the provided information.";
            return false;
        }

        confirmationError.innerHTML = "";
        return true;
    }

    /* =================================
       Clear Errors While Typing
    ================================= */

    adminName.addEventListener("input", function () {
        nameError.innerHTML = "";
    });

    adminEmail.addEventListener("input", function () {
        adminEmailError.innerHTML = "";
    });

    adminPassword.addEventListener("input", function () {
        adminPasswordError.innerHTML = "";
        adminSuccessMessage.innerHTML = "";
        checkAdminPasswordStrength();
    });

    employee.addEventListener("input", function () {
        employeeError.innerHTML = "";
    });

    adminPhone.addEventListener("input", function () {
        phoneError.innerHTML = "";
    });

    adminAddress.addEventListener("input", function () {
        addressError.innerHTML = "";
    });

    profile.addEventListener("change", function () {
        profileError.innerHTML = "";
    });

    /* =================================
       Admin Form Submit
    ================================= */

    adminForm.addEventListener("submit", function (event) {

        /* Stop automatic form submission */
        event.preventDefault();

        /* Check every field */
        let nameValid = validateAdminName();
        let emailValid = validateAdminEmail();
        let passwordValid = validateAdminPassword();
        let employeeValid = validateEmployee();
        let phoneValid = validateAdminPhone();
        let employmentValid = validateEmployment();
        let addressValid = validateAdminAddress();
        let profileValid = validateProfile();
        let permissionValid = validatePermission();
        let confirmationValid = validateConfirmation();

        /* Submit only when everything is valid */
        if (
            nameValid &&
            emailValid &&
            passwordValid &&
            employeeValid &&
            phoneValid &&
            employmentValid &&
            addressValid &&
            profileValid &&
            permissionValid &&
            confirmationValid
        ) {
            adminSuccessMessage.textContent = "Checking…";
            adminForm.submit();
        } else {
            adminSuccessMessage.innerHTML = "";
        }

    });
}

/* =================================
   CUSTOMER REGISTRATION PAGE
================================= */

let customerForm = document.getElementById("customerForm");

/* Run only on Customer Page */
if (customerForm) {

    /* =================================
       Customer Form Elements
    ================================= */

    let customerName = document.getElementById("customerFullname");
    let customerEmail = document.getElementById("customerEmail");
    let customerPassword = document.getElementById("customerPassword");
    let customerPhone = document.getElementById("customerPhone");
    let customerAddress = document.getElementById("customerAddress");
    let curtainType = document.getElementById("curtainType");
    let customerColor = document.getElementById("customerColor");

    /* =================================
       Error Elements
    ================================= */

    let customerNameError = document.getElementById("customerNameError");
    let customerEmailError = document.getElementById("customerEmailError");
    let customerPasswordError = document.getElementById("customerPasswordError");
    let customerPhoneError = document.getElementById("customerPhoneError");
    let customerAddressError = document.getElementById("customerAddressError");
    let curtainTypeError = document.getElementById("curtainTypeError");
    let customerColorError = document.getElementById("customerColorError");
    let installationError = document.getElementById("installationError");
    let preferenceError = document.getElementById("preferenceError");
    let customerPasswordStrength = document.getElementById("customerPasswordStrength");
    let customerSuccessMessage = document.getElementById("customerSuccessMessage");

    /* =================================
       Name Validation
    ================================= */

    function validateCustomerName() {

        let name = customerName.value.trim();
        let namePattern = /^[A-Za-z ]+$/;

        if (name === "") {
            customerNameError.innerHTML = "Full Name field is empty.";
            return false;
        }

        if (!namePattern.test(name)) {
            customerNameError.innerHTML = "Full Name can contain only letters.";
            return false;
        }

        customerNameError.innerHTML = "";
        return true;
    }

    /* =================================
       Email Validation
    ================================= */

    function validateCustomerEmail() {

        let email = customerEmail.value.trim();
        let emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (email === "") {
            customerEmailError.innerHTML = "Email field is empty.";
            return false;
        }

        if (!emailPattern.test(email)) {
            customerEmailError.innerHTML = "Enter a valid email address.";
            return false;
        }

        customerEmailError.innerHTML = "";
        return true;
    }

    /* =================================
       Password Validation
    ================================= */

    function validateCustomerPassword() {

        let password = customerPassword.value;

        if (password === "") {
            customerPasswordError.innerHTML = "Password field is empty.";
            return false;
        }

        if (Array.from(password).length < 8) {
            customerPasswordError.innerHTML = "Password must contain at least 8 characters.";
            return false;
        }

        customerPasswordError.innerHTML = "";
        return true;
    }

    /* =================================
       Password Strength
    ================================= */

    function checkCustomerPasswordStrength() {

        let password = customerPassword.value;

        let hasNumber = /[0-9]/.test(password);
        let hasSpecial = /[!@#$%^&*]/.test(password);
        let hasUppercase = /[A-Z]/.test(password);
        let hasLowercase = /[a-z]/.test(password);

        if (password === "") {
            customerPasswordStrength.innerHTML = "";
            customerPasswordStrength.className = "password-strength";
            return;
        }

        /* Weak */
        if (Array.from(password).length < 8 || !hasNumber) {
            customerPasswordStrength.innerHTML = "Weak Password";
            customerPasswordStrength.className = "password-strength weak";
            return;
        }

        /* Strong */
        if (hasNumber && hasSpecial && hasUppercase && hasLowercase) {
            customerPasswordStrength.innerHTML = "Strong Password";
            customerPasswordStrength.className = "password-strength strong";
            return;
        }

        /* Medium */
        customerPasswordStrength.innerHTML = "Medium Password";
        customerPasswordStrength.className = "password-strength medium";
    }

    /* =================================
       Phone Validation
    ================================= */

    function validateCustomerPhone() {

        let phone = customerPhone.value.trim();
        let phonePattern = /^[0-9]{11}$/;

        if (phone === "") {
            customerPhoneError.innerHTML = "Phone Number field is empty.";
            return false;
        }

        if (!phonePattern.test(phone)) {
            customerPhoneError.innerHTML = "Phone Number must contain exactly 11 digits.";
            return false;
        }

        customerPhoneError.innerHTML = "";
        return true;
    }

    /* =================================
       Address Validation
    ================================= */

    function validateCustomerAddress() {

        let address = customerAddress.value.trim();

        if (address === "") {
            customerAddressError.innerHTML = "Delivery Address field is empty.";
            return false;
        }

        customerAddressError.innerHTML = "";
        return true;
    }

    /* =================================
       Curtain Type Validation
    ================================= */

    function validateCurtainType() {

        if (curtainType.value === "") {
            curtainTypeError.innerHTML = "Please select a Curtain Type.";
            return false;
        }

        curtainTypeError.innerHTML = "";
        return true;
    }

    /* =================================
       Preferred Color Validation
    ================================= */

    function validateCustomerColor() {

        let color = customerColor.value.trim();
        let colorPattern = /^[A-Za-z ]+$/;

        if (color === "") {
            customerColorError.innerHTML = "Preferred Color field is empty.";
            return false;
        }

        if (!colorPattern.test(color)) {
            customerColorError.innerHTML = "Preferred Color can contain only letters.";
            return false;
        }

        customerColorError.innerHTML = "";
        return true;
    }

    /* =================================
       Installation Validation
    ================================= */

    function validateInstallation() {

        let installation = customerForm.querySelector('input[name="installation"]:checked');

        if (!installation) {
            installationError.innerHTML = "Please select Installation Service.";
            return false;
        }

        installationError.innerHTML = "";
        return true;
    }

    /* =================================
       Service Preference Validation
    ================================= */

    function validateCustomerPreference() {

        /* .html page uses name="customerPreference", .php page uses name="customerPreference[]" */
        let preference = customerForm.querySelector('input[name="customerPreference"]:checked, input[name="customerPreference[]"]:checked');

        if (!preference) {
            preferenceError.innerHTML = "Select at least one Service Preference.";
            return false;
        }

        preferenceError.innerHTML = "";
        return true;
    }

    /* =================================
       Clear Errors While Typing
    ================================= */

    customerName.addEventListener("input", function () {
        customerNameError.innerHTML = "";
    });

    customerEmail.addEventListener("input", function () {
        customerEmailError.innerHTML = "";
    });

    customerPassword.addEventListener("input", function () {
        customerPasswordError.innerHTML = "";
        customerSuccessMessage.innerHTML = "";
        checkCustomerPasswordStrength();
    });

    customerPhone.addEventListener("input", function () {
        customerPhoneError.innerHTML = "";
    });

    customerAddress.addEventListener("input", function () {
        customerAddressError.innerHTML = "";
    });

    customerColor.addEventListener("input", function () {
        customerColorError.innerHTML = "";
    });

    curtainType.addEventListener("change", function () {
        curtainTypeError.innerHTML = "";
    });

    /* =================================
       Customer Form Submit
    ================================= */

    customerForm.addEventListener("submit", function (event) {

        /* Stop automatic submission */
        event.preventDefault();

        let nameValid = validateCustomerName();
        let emailValid = validateCustomerEmail();
        let passwordValid = validateCustomerPassword();
        let phoneValid = validateCustomerPhone();
        let addressValid = validateCustomerAddress();
        let curtainValid = validateCurtainType();
        let colorValid = validateCustomerColor();
        let installationValid = validateInstallation();
        let preferenceValid = validateCustomerPreference();

        /* Submit only when everything is valid */
        if (
            nameValid &&
            emailValid &&
            passwordValid &&
            phoneValid &&
            addressValid &&
            curtainValid &&
            colorValid &&
            installationValid &&
            preferenceValid
        ) {
            customerSuccessMessage.textContent = "Checking…";
            customerForm.submit();
        } else {
            customerSuccessMessage.innerHTML = "";
        }

    });
}

/* =================================
   MANAGER REGISTRATION PAGE
================================= */

let managerForm = document.getElementById("managerForm");

if (managerForm) {

    /* =================================
       Form Elements
    ================================= */

    let managerName = document.getElementById("managerFullname");
    let managerEmail = document.getElementById("managerEmail");
    let managerPassword = document.getElementById("managerPassword");
    let managerPhone = document.getElementById("managerPhone");
    let managerEmployee = document.getElementById("managerEmployee");
    let managerBranch = document.getElementById("managerBranch");
    let managerExperience = document.getElementById("managerExperience");
    let managerDepartment = document.getElementById("managerDepartment");

    /* =================================
       Error Elements
    ================================= */

    let managerNameError = document.getElementById("managerNameError");
    let managerEmailError = document.getElementById("managerEmailError");
    let managerPasswordError = document.getElementById("managerPasswordError");
    let managerPhoneError = document.getElementById("managerPhoneError");
    let managerEmployeeError = document.getElementById("managerEmployeeError");
    let managerBranchError = document.getElementById("managerBranchError");
    let managerExperienceError = document.getElementById("managerExperienceError");
    let managerDepartmentError = document.getElementById("managerDepartmentError");
    let managerShiftError = document.getElementById("managerShiftError");
    let managerResponsibilityError = document.getElementById("managerResponsibilityError");
    let managerPasswordStrength = document.getElementById("managerPasswordStrength");
    let managerSuccessMessage = document.getElementById("managerSuccessMessage");

    /* =================================
       Name Validation
    ================================= */

    function validateManagerName() {

        let name = managerName.value.trim();
        let namePattern = /^[A-Za-z ]+$/;

        if (name === "") {
            managerNameError.innerHTML = "Full Name field is empty.";
            return false;
        }

        if (!namePattern.test(name)) {
            managerNameError.innerHTML = "Full Name can contain only letters.";
            return false;
        }

        managerNameError.innerHTML = "";
        return true;
    }

    /* =================================
       Email Validation
    ================================= */

    function validateManagerEmail() {

        let email = managerEmail.value.trim();
        let emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (email === "") {
            managerEmailError.innerHTML = "Email field is empty.";
            return false;
        }

        if (!emailPattern.test(email)) {
            managerEmailError.innerHTML = "Enter a valid email address.";
            return false;
        }

        managerEmailError.innerHTML = "";
        return true;
    }

    /* =================================
       Password Validation
    ================================= */

    function validateManagerPassword() {

        let password = managerPassword.value;

        if (password === "") {
            managerPasswordError.innerHTML = "Password field is empty.";
            return false;
        }

        if (Array.from(password).length < 8) {
            managerPasswordError.innerHTML = "Password must contain at least 8 characters.";
            return false;
        }

        managerPasswordError.innerHTML = "";
        return true;
    }

    /* =================================
       Password Strength
    ================================= */

    function checkManagerPasswordStrength() {

        let password = managerPassword.value;

        let hasNumber = /[0-9]/.test(password);
        let hasSpecial = /[!@#$%^&*]/.test(password);
        let hasUppercase = /[A-Z]/.test(password);
        let hasLowercase = /[a-z]/.test(password);

        if (password === "") {
            managerPasswordStrength.innerHTML = "";
            managerPasswordStrength.className = "password-strength";
            return;
        }

        /* Weak */
        if (Array.from(password).length < 8 || !hasNumber) {
            managerPasswordStrength.innerHTML = "Weak Password";
            managerPasswordStrength.className = "password-strength weak";
            return;
        }

        /* Strong */
        if (hasNumber && hasSpecial && hasUppercase && hasLowercase) {
            managerPasswordStrength.innerHTML = "Strong Password";
            managerPasswordStrength.className = "password-strength strong";
            return;
        }

        /* Medium */
        managerPasswordStrength.innerHTML = "Medium Password";
        managerPasswordStrength.className = "password-strength medium";
    }

    /* =================================
       Phone Validation
    ================================= */

    function validateManagerPhone() {

        let phone = managerPhone.value.trim();
        let phonePattern = /^[0-9]{11}$/;

        if (phone === "") {
            managerPhoneError.innerHTML = "Phone Number field is empty.";
            return false;
        }

        if (!phonePattern.test(phone)) {
            managerPhoneError.innerHTML = "Phone Number must contain exactly 11 digits.";
            return false;
        }

        managerPhoneError.innerHTML = "";
        return true;
    }

    /* =================================
       Employee ID Validation
    ================================= */

    function validateManagerEmployee() {

        let employee = managerEmployee.value.trim();
        let employeePattern = /^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/;

        if (employee === "") {
            managerEmployeeError.innerHTML = "Employee ID field is empty.";
            return false;
        }

        if (!employeePattern.test(employee)) {
            managerEmployeeError.innerHTML = "Employee ID must contain letters and numbers.";
            return false;
        }

        managerEmployeeError.innerHTML = "";
        return true;
    }

    /* =================================
       Branch Validation
    ================================= */

    function validateManagerBranch() {

        let branch = managerBranch.value.trim();
        let branchPattern = /^[A-Za-z ]+$/;

        if (branch === "") {
            managerBranchError.innerHTML = "Branch Location field is empty.";
            return false;
        }

        if (!branchPattern.test(branch)) {
            managerBranchError.innerHTML = "Branch Location can contain only letters.";
            return false;
        }

        managerBranchError.innerHTML = "";
        return true;
    }

    /* =================================
       Experience Validation
    ================================= */

    function validateManagerExperience() {

        let experience = managerExperience.value;

        if (experience === "") {
            managerExperienceError.innerHTML = "Years of Experience field is empty.";
            return false;
        }

        if (Number(experience) < 0 || Number(experience) > 50) {
            managerExperienceError.innerHTML = "Enter experience between 0 and 50 years.";
            return false;
        }

        managerExperienceError.innerHTML = "";
        return true;
    }

    /* =================================
       Department Validation
    ================================= */

    function validateManagerDepartment() {

        if (managerDepartment.value === "") {
            managerDepartmentError.innerHTML = "Please select a Department.";
            return false;
        }

        managerDepartmentError.innerHTML = "";
        return true;
    }

    /* =================================
       Shift Validation
    ================================= */

    function validateManagerShift() {

        let shift = managerForm.querySelector('input[name="managerShift"]:checked');

        if (!shift) {
            managerShiftError.innerHTML = "Please select a Work Shift.";
            return false;
        }

        managerShiftError.innerHTML = "";
        return true;
    }

    /* =================================
       Responsibility Validation
    ================================= */

    function validateManagerResponsibility() {

        /* .html page uses name="managerResponsibility", .php page uses name="managerResponsibility[]" */
        let responsibility = managerForm.querySelector('input[name="managerResponsibility"]:checked, input[name="managerResponsibility[]"]:checked');

        if (!responsibility) {
            managerResponsibilityError.innerHTML = "Select at least one Management Responsibility.";
            return false;
        }

        managerResponsibilityError.innerHTML = "";
        return true;
    }

    /* =================================
       Live Input Events
    ================================= */

    managerPassword.addEventListener("input", function () {
        managerPasswordError.innerHTML = "";
        managerSuccessMessage.innerHTML = "";
        checkManagerPasswordStrength();
    });

    managerName.addEventListener("input", function () {
        managerNameError.innerHTML = "";
    });

    managerEmail.addEventListener("input", function () {
        managerEmailError.innerHTML = "";
    });

    managerPhone.addEventListener("input", function () {
        managerPhoneError.innerHTML = "";
    });

    managerEmployee.addEventListener("input", function () {
        managerEmployeeError.innerHTML = "";
    });

    managerBranch.addEventListener("input", function () {
        managerBranchError.innerHTML = "";
    });

    managerExperience.addEventListener("input", function () {
        managerExperienceError.innerHTML = "";
    });

    managerDepartment.addEventListener("change", function () {
        managerDepartmentError.innerHTML = "";
    });

    /* =================================
       Manager Form Submit
    ================================= */

    managerForm.addEventListener("submit", function (event) {

        event.preventDefault();

        let nameValid = validateManagerName();
        let emailValid = validateManagerEmail();
        let passwordValid = validateManagerPassword();
        let phoneValid = validateManagerPhone();
        let employeeValid = validateManagerEmployee();
        let branchValid = validateManagerBranch();
        let experienceValid = validateManagerExperience();
        let departmentValid = validateManagerDepartment();
        let shiftValid = validateManagerShift();
        let responsibilityValid = validateManagerResponsibility();

        if (
            nameValid &&
            emailValid &&
            passwordValid &&
            phoneValid &&
            employeeValid &&
            branchValid &&
            experienceValid &&
            departmentValid &&
            shiftValid &&
            responsibilityValid
        ) {
            managerSuccessMessage.textContent = "Checking…";
            managerForm.submit();
        } else {
            managerSuccessMessage.innerHTML = "";
        }

    });
}

/* =================================
   SELLER REGISTRATION PAGE
================================= */

let sellerForm = document.getElementById("sellerForm");

/* Run only on Seller Page */
if (sellerForm) {

    /* =================================
       Form Elements
    ================================= */

    let sellerName = document.getElementById("sellerFullname");
    let sellerEmail = document.getElementById("sellerEmail");
    let sellerPassword = document.getElementById("sellerPassword");
    let sellerPhone = document.getElementById("sellerPhone");
    let sellerEmployee = document.getElementById("sellerEmployee");
    let sellerExperience = document.getElementById("sellerExperience");
    let sellingSection = document.getElementById("sellingSection");

    /* =================================
       Error Elements
    ================================= */

    let sellerNameError = document.getElementById("sellerNameError");
    let sellerEmailError = document.getElementById("sellerEmailError");
    let sellerPasswordError = document.getElementById("sellerPasswordError");
    let sellerPhoneError = document.getElementById("sellerPhoneError");
    let sellerEmployeeError = document.getElementById("sellerEmployeeError");
    let sellerExperienceError = document.getElementById("sellerExperienceError");
    let sellingSectionError = document.getElementById("sellingSectionError");
    let sellerShiftError = document.getElementById("sellerShiftError");
    let sellerResponsibilityError = document.getElementById("sellerResponsibilityError");
    let sellerPasswordStrength = document.getElementById("sellerPasswordStrength");
    let sellerSuccessMessage = document.getElementById("sellerSuccessMessage");

    /* =================================
       Full Name Validation
    ================================= */

    function validateSellerName() {

        let name = sellerName.value.trim();
        let namePattern = /^[A-Za-z ]+$/;

        if (name === "") {
            sellerNameError.innerHTML = "Full Name field is empty.";
            return false;
        }

        if (!namePattern.test(name)) {
            sellerNameError.innerHTML = "Full Name can contain only letters.";
            return false;
        }

        sellerNameError.innerHTML = "";
        return true;
    }

    /* =================================
       Email Validation
    ================================= */

    function validateSellerEmail() {

        let email = sellerEmail.value.trim();
        let emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (email === "") {
            sellerEmailError.innerHTML = "Email field is empty.";
            return false;
        }

        if (!emailPattern.test(email)) {
            sellerEmailError.innerHTML = "Enter a valid email address.";
            return false;
        }

        sellerEmailError.innerHTML = "";
        return true;
    }

    /* =================================
       Password Validation
    ================================= */

    function validateSellerPassword() {

        let password = sellerPassword.value;

        if (password === "") {
            sellerPasswordError.innerHTML = "Password field is empty.";
            return false;
        }

        if (Array.from(password).length < 8) {
            sellerPasswordError.innerHTML = "Password must contain at least 8 characters.";
            return false;
        }

        sellerPasswordError.innerHTML = "";
        return true;
    }

    /* =================================
       Password Strength
    ================================= */

    function checkSellerPasswordStrength() {

        let password = sellerPassword.value;

        let hasNumber = /[0-9]/.test(password);
        let hasSpecial = /[!@#$%^&*]/.test(password);
        let hasUppercase = /[A-Z]/.test(password);
        let hasLowercase = /[a-z]/.test(password);

        if (password === "") {
            sellerPasswordStrength.innerHTML = "";
            sellerPasswordStrength.className = "password-strength";
            return;
        }

        /* Weak */
        if (Array.from(password).length < 8 || !hasNumber) {
            sellerPasswordStrength.innerHTML = "Weak Password";
            sellerPasswordStrength.className = "password-strength weak";
            return;
        }

        /* Strong */
        if (hasNumber && hasSpecial && hasUppercase && hasLowercase) {
            sellerPasswordStrength.innerHTML = "Strong Password";
            sellerPasswordStrength.className = "password-strength strong";
            return;
        }

        /* Medium */
        sellerPasswordStrength.innerHTML = "Medium Password";
        sellerPasswordStrength.className = "password-strength medium";
    }

    /* =================================
       Phone Validation
    ================================= */

    function validateSellerPhone() {

        let phone = sellerPhone.value.trim();
        let phonePattern = /^[0-9]{11}$/;

        if (phone === "") {
            sellerPhoneError.innerHTML = "Phone Number field is empty.";
            return false;
        }

        if (!phonePattern.test(phone)) {
            sellerPhoneError.innerHTML = "Phone Number must contain exactly 11 digits.";
            return false;
        }

        sellerPhoneError.innerHTML = "";
        return true;
    }

    /* =================================
       Employee ID Validation
    ================================= */

    function validateSellerEmployee() {

        let employee = sellerEmployee.value.trim();
        let employeePattern = /^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/;

        if (employee === "") {
            sellerEmployeeError.innerHTML = "Employee ID field is empty.";
            return false;
        }

        if (!employeePattern.test(employee)) {
            sellerEmployeeError.innerHTML = "Employee ID must contain letters and numbers.";
            return false;
        }

        sellerEmployeeError.innerHTML = "";
        return true;
    }

    /* =================================
       Experience Validation
    ================================= */

    function validateSellerExperience() {

        let experience = sellerExperience.value;

        if (experience === "") {
            sellerExperienceError.innerHTML = "Experience field is empty.";
            return false;
        }

        if (Number(experience) < 0 || Number(experience) > 50) {
            sellerExperienceError.innerHTML = "Enter experience between 0 and 50 years.";
            return false;
        }

        sellerExperienceError.innerHTML = "";
        return true;
    }

    /* =================================
       Selling Section Validation
    ================================= */

    function validateSellingSection() {

        if (sellingSection.value === "") {
            sellingSectionError.innerHTML = "Please select a Selling Section.";
            return false;
        }

        sellingSectionError.innerHTML = "";
        return true;
    }

    /* =================================
       Work Shift Validation
    ================================= */

    function validateSellerShift() {

        let shift = sellerForm.querySelector('input[name="sellerShift"]:checked');

        if (!shift) {
            sellerShiftError.innerHTML = "Please select a Work Shift.";
            return false;
        }

        sellerShiftError.innerHTML = "";
        return true;
    }

    /* =================================
       Responsibility Validation
    ================================= */

    function validateSellerResponsibility() {

        /* .html page uses name="sellerResponsibility", .php page uses name="sellerResponsibility[]" */
        let responsibility = sellerForm.querySelector('input[name="sellerResponsibility"]:checked, input[name="sellerResponsibility[]"]:checked');

        if (!responsibility) {
            sellerResponsibilityError.innerHTML = "Select at least one Seller Responsibility.";
            return false;
        }

        sellerResponsibilityError.innerHTML = "";
        return true;
    }

    /* =================================
       Clear Errors While Typing
    ================================= */

    sellerName.addEventListener("input", function () {
        sellerNameError.innerHTML = "";
    });

    sellerEmail.addEventListener("input", function () {
        sellerEmailError.innerHTML = "";
    });

    sellerPassword.addEventListener("input", function () {
        sellerPasswordError.innerHTML = "";
        sellerSuccessMessage.innerHTML = "";
        checkSellerPasswordStrength();
    });

    sellerPhone.addEventListener("input", function () {
        sellerPhoneError.innerHTML = "";
    });

    sellerEmployee.addEventListener("input", function () {
        sellerEmployeeError.innerHTML = "";
    });

    sellerExperience.addEventListener("input", function () {
        sellerExperienceError.innerHTML = "";
    });

    sellingSection.addEventListener("change", function () {
        sellingSectionError.innerHTML = "";
    });

    /* =================================
       Seller Form Submit
    ================================= */

    sellerForm.addEventListener("submit", function (event) {

        /* Stop automatic form submission */
        event.preventDefault();

        let nameValid = validateSellerName();
        let emailValid = validateSellerEmail();
        let passwordValid = validateSellerPassword();
        let phoneValid = validateSellerPhone();
        let employeeValid = validateSellerEmployee();
        let experienceValid = validateSellerExperience();
        let sellingValid = validateSellingSection();
        let shiftValid = validateSellerShift();
        let responsibilityValid = validateSellerResponsibility();

        /* Submit only when everything is valid */
        if (
            nameValid &&
            emailValid &&
            passwordValid &&
            phoneValid &&
            employeeValid &&
            experienceValid &&
            sellingValid &&
            shiftValid &&
            responsibilityValid
        ) {
            sellerSuccessMessage.textContent = "Checking…";
            sellerForm.submit();
        } else {
            sellerSuccessMessage.innerHTML = "";
        }

    });
}

