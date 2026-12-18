<section class="manager-register-section">

        <div class="manager-register-box">

            <h2>Manager Registration</h2>

            <p>A shop admin must approve your account before you can sign in.</p>

            <form
                id="managerForm"
                action="?page=register&amp;role=manager"
                method="post"
                novalidate
            >
                <?= csrf() ?>
                <?php if (!empty($errors)): ?>
                    <?php if (array_filter($errors)): ?><p class="alert" role="alert"><?= e($errors['form'] ?? 'Check the highlighted fields and re-enter your password.') ?></p><?php endif ?>
                <?php endif ?>

                <!-- Full Name -->
                <label for="managerFullname">
                    Full Name
                </label>

                <input
                    type="text"
                    id="managerFullname"
                    name="fullname"
                    placeholder="Enter full name"
                    value="<?= e($old['fullname']) ?>"
                >

                <span
                    id="managerNameError"
                    class="error-message"><?= e($errors['fullname']) ?></span>


                <!-- Email -->
                <label for="managerEmail">
                    Email
                </label>

                <input
                    type="email"
                    id="managerEmail"
                    name="email"
                    placeholder="name@gmail.com"
                    value="<?= e($old['email']) ?>"
                >

                <span
                    id="managerEmailError"
                    class="error-message"><?= e($errors['email']) ?></span>


                <!-- Password -->
                <label for="managerPassword">
                    Password
                </label>

                <div class="manager-password-box">

                    <input
                        type="password"
                        id="managerPassword"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        id="managerTogglePassword"
                        class="manager-eye-btn">
                        Show
                    </button>

                </div>

                <span
                    id="managerPasswordError"
                    class="error-message"><?= e($errors['password']) ?></span>

                <span
                    id="managerPasswordStrength"
                    class="password-strength">
                </span>


                <!-- Phone Number -->
                <label for="managerPhone">
                    Phone Number
                </label>

                <input
                    type="tel"
                    id="managerPhone"
                    name="phone"
                    placeholder="Example: 01712345678"
                    value="<?= e($old['phone']) ?>"
                >

                <span
                    id="managerPhoneError"
                    class="error-message"><?= e($errors['phone']) ?></span>


                <!-- Employee ID -->
                <label for="managerEmployee">
                    Employee ID
                </label>

                <input
                    type="text"
                    id="managerEmployee"
                    name="employee-id"
                    placeholder="Example: MGR101"
                    value="<?= e($old['employee-id']) ?>"
                >

                <span
                    id="managerEmployeeError"
                    class="error-message"><?= e($errors['employee-id']) ?></span>


                <!-- Branch Location -->
                <label for="managerBranch">
                    Branch Location
                </label>

                <input
                    type="text"
                    id="managerBranch"
                    name="branch"
                    placeholder="Enter branch location"
                    value="<?= e($old['branch']) ?>"
                >

                <span
                    id="managerBranchError"
                    class="error-message"><?= e($errors['branch']) ?></span>


                <!-- Experience -->
                <label for="managerExperience">
                    Years of Experience
                </label>

                <input
                    type="number"
                    id="managerExperience"
                    name="experience"
                    placeholder="Enter years of experience"
                    value="<?= e($old['experience']) ?>"
                >

                <span
                    id="managerExperienceError"
                    class="error-message"><?= e($errors['experience']) ?></span>


                <!-- Department -->
                <label for="managerDepartment">
                    Department
                </label>

                <select
                    id="managerDepartment"
                    name="department"
                >

                    <option value="">
                        Select Department
                    </option>

                    <option value="inventory" <?= selected($old['department'] === 'inventory') ?>>
                        Inventory
                    </option>

                    <option value="sales" <?= selected($old['department'] === 'sales') ?>>
                        Sales
                    </option>

                    <option value="orders" <?= selected($old['department'] === 'orders') ?>>
                        Order Management
                    </option>

                    <option value="customer-service" <?= selected($old['department'] === 'customer-service') ?>>
                        Customer Service
                    </option>

                </select>

                <span
                    id="managerDepartmentError"
                    class="error-message"><?= e($errors['department']) ?></span>


                <!-- Work Shift -->
                <label>
                    Work Shift
                </label>

                <div class="manager-radio">

                    <label>

                        <input
                            type="radio"
                            name="managerShift"
                            value="morning"
                            <?= checked($old['shift'] === 'morning') ?>
                        >

                        Morning

                    </label>

                    <label>

                        <input
                            type="radio"
                            name="managerShift"
                            value="evening"
                            <?= checked($old['shift'] === 'evening') ?>
                        >

                        Evening

                    </label>

                </div>

                <span
                    id="managerShiftError"
                    class="error-message"><?= e($errors['shift']) ?></span>


                <!-- Management Responsibilities -->
                <label>
                    Management Responsibilities
                </label>

                <div class="manager-responsibility">

                    <label>

                        <input
                            type="checkbox"
                            name="managerResponsibility[]"
                            value="inventory"
                            <?= checked(in_array('inventory', $old['responsibility'], true)) ?>
                        >

                        Manage Curtain Inventory

                    </label>

                    <label>

                        <input
                            type="checkbox"
                            name="managerResponsibility[]"
                            value="sales"
                            <?= checked(in_array('sales', $old['responsibility'], true)) ?>
                        >

                        Manage Sales

                    </label>

                    <label>

                        <input
                            type="checkbox"
                            name="managerResponsibility[]"
                            value="orders"
                            <?= checked(in_array('orders', $old['responsibility'], true)) ?>
                        >

                        Manage Orders

                    </label>

                    <label>

                        <input
                            type="checkbox"
                            name="managerResponsibility[]"
                            value="staff"
                            <?= checked(in_array('staff', $old['responsibility'], true)) ?>
                        >

                        Manage Staff

                    </label>

                </div>

                <span
                    id="managerResponsibilityError"
                    class="error-message"><?= e($errors['responsibility']) ?></span>


                <!-- Success Message -->
                <p
                    id="managerSuccessMessage"
                    class="success-message"></p>


                <!-- Buttons -->
                <div class="manager-form-buttons">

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
