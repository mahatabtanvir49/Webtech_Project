<section class="admin-register-section">

        <div class="admin-register-box">

            <h2>Admin Registration</h2>

            <p>A shop admin must approve your account before you can sign in.</p>

            <form
                id="adminForm"
                action="?page=register&amp;role=admin"
                method="post"
                enctype="multipart/form-data"
                novalidate
            >
                <?= csrf() ?>
                <?php if (!empty($errors)): ?>
                    <?php if (array_filter($errors)): ?><p class="alert" role="alert"><?= e($errors['form'] ?? 'Check the highlighted fields and re-enter your password.') ?></p><?php endif ?>
                <?php endif ?>

                <!-- Full Name -->

                <label for="fullname">
                    Full Name
                </label>

                <input
                    type="text"
                    id="fullname"
                    name="fullname"
                    placeholder="Enter full name"
                    value="<?= e($old['fullname']) ?>"
                >

                <span
                    id="nameError"
                    class="error-message"><?= e($errors['fullname']) ?></span>


                <!-- Email -->

                <label for="adminEmail">
                    Email
                </label>

                <input
                    type="email"
                    id="adminEmail"
                    name="email"
                    placeholder="name@gmail.com"
                    value="<?= e($old['email']) ?>"
                >

                <span
                    id="adminEmailError"
                    class="error-message"><?= e($errors['email']) ?></span>


                <!-- Password -->

                <label for="adminPassword">
                    Password
                </label>

                <div class="admin-password-box">

                    <input
                        type="password"
                        id="adminPassword"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        id="adminTogglePassword"
                        class="admin-eye-btn">
                        Show
                    </button>

                </div>

                <span
                    id="adminPasswordError"
                    class="error-message"><?= e($errors['password']) ?></span>

                <span
                    id="adminPasswordStrength"
                    class="password-strength">
                </span>


                <!-- Employee ID -->

                <label for="employee">
                    Employee ID
                </label>

                <input
                    type="text"
                    id="employee"
                    name="employee"
                    placeholder="Example: ADM101"
                    value="<?= e($old['employee']) ?>"
                >

                <span
                    id="employeeError"
                    class="error-message"><?= e($errors['employee']) ?></span>


                <!-- Phone Number -->

                <label for="adminPhone">
                    Phone Number
                </label>

                <input
                    type="tel"
                    id="adminPhone"
                    name="phone"
                    placeholder="Example: 01712345678"
                    value="<?= e($old['phone']) ?>"
                >

                <span
                    id="phoneError"
                    class="error-message"><?= e($errors['phone']) ?></span>


                <!-- Employment Type -->

                <label>
                    Employment Type
                </label>

                <div class="radio-group">

                    <label>
                        <input
                            type="radio"
                            name="employment"
                            value="full-time"
                            <?= checked($old['employment'] === 'full-time') ?>
                        >
                        Full Time
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="employment"
                            value="part-time"
                            <?= checked($old['employment'] === 'part-time') ?>
                        >
                        Part Time
                    </label>

                </div>

                <span
                    id="employmentError"
                    class="error-message"><?= e($errors['employment']) ?></span>


                <!-- Address -->

                <label for="adminAddress">
                    Address
                </label>

                <textarea
                    id="adminAddress"
                    name="address"
                    rows="3"
                    placeholder="Enter address"
                ><?= e($old['address']) ?></textarea>

                <span
                    id="addressError"
                    class="error-message"><?= e($errors['address']) ?></span>


                <!-- Profile Picture -->

                <label for="profile">
                    Profile Picture
                </label>

                <input
                    type="file"
                    id="profile"
                    name="profile"
                    accept="image/*"
                >

                <span
                    id="profileError"
                    class="error-message"><?= e($errors['profile']) ?></span>


                <!-- Admin Permissions -->

                <label>
                    Admin Permissions
                </label>

                <div class="permission-box">

                    <label>
                        <input
                            type="checkbox"
                            name="permission[]"
                            value="inventory"
                            <?= checked(in_array('inventory', $old['permission'], true)) ?>
                        >
                        Manage Curtain Inventory
                    </label>

                    <label>
                        <input
                            type="checkbox"
                            name="permission[]"
                            value="orders"
                            <?= checked(in_array('orders', $old['permission'], true)) ?>
                        >
                        Manage Orders
                    </label>

                    <label>
                        <input
                            type="checkbox"
                            name="permission[]"
                            value="customers"
                            <?= checked(in_array('customers', $old['permission'], true)) ?>
                        >
                        Manage Customers
                    </label>

                    <label>
                        <input
                            type="checkbox"
                            name="permission[]"
                            value="sales"
                            <?= checked(in_array('sales', $old['permission'], true)) ?>
                        >
                        Manage Sales
                    </label>

                </div>

                <span
                    id="permissionError"
                    class="error-message"><?= e($errors['permission']) ?></span>


                <!-- Confirmation -->

                <div class="confirm-box">

                    <label>

                        <input
                            type="checkbox"
                            id="confirmation"
                            name="confirmation"
                            <?= checked($old['confirmation']) ?>
                        >

                        I confirm the provided information is correct.

                    </label>

                </div>

                <span
                    id="confirmationError"
                    class="error-message"><?= e($errors['confirmation']) ?></span>


                <!-- Success Message -->

                <p
                    id="adminSuccessMessage"
                    class="success-message"></p>


                <!-- Buttons -->

                <div class="admin-form-buttons">

                    <button type="submit">
                        Register
                    </button>

                    <a href="?page=register">
                        Back
                    </a>

                </div>

            </form>

        </div>

    </section>
