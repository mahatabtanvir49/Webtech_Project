<section class="seller-register-section">

        <div class="seller-register-box">

            <h2>Seller Registration</h2>

            <p>A shop admin must approve your account before you can sign in.</p>


            <form
                id="sellerForm"
                action="?page=register&amp;role=seller"
                method="post"
                novalidate
            >
                <?= csrf() ?>
                <?php if (!empty($errors)): ?>
                    <?php if (array_filter($errors)): ?><p class="alert" role="alert"><?= e($errors['form'] ?? 'Check the highlighted fields and re-enter your password.') ?></p><?php endif ?>
                <?php endif ?>

                <!-- Full Name -->
                <label for="sellerFullname">
                    Full Name
                </label>

                <input
                    type="text"
                    id="sellerFullname"
                    name="fullname"
                    placeholder="Enter full name"
                    value="<?= e($old['fullname']) ?>"
                >

                <span
                    id="sellerNameError"
                    class="error-message"><?= e($errors['fullname']) ?></span>


                <!-- Email -->
                <label for="sellerEmail">
                    Email
                </label>

                <input
                    type="email"
                    id="sellerEmail"
                    name="email"
                    placeholder="name@gmail.com"
                    value="<?= e($old['email']) ?>"
                >

                <span
                    id="sellerEmailError"
                    class="error-message"><?= e($errors['email']) ?></span>


                <!-- Password -->
                <label for="sellerPassword">
                    Password
                </label>

                <div class="seller-password-box">

                    <input
                        type="password"
                        id="sellerPassword"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        id="sellerTogglePassword"
                        class="seller-eye-btn">
                        Show
                    </button>

                </div>

                <span
                    id="sellerPasswordError"
                    class="error-message"><?= e($errors['password']) ?></span>

                <span
                    id="sellerPasswordStrength"
                    class="password-strength">
                </span>


                <!-- Phone Number -->
                <label for="sellerPhone">
                    Phone Number
                </label>

                <input
                    type="tel"
                    id="sellerPhone"
                    name="phone"
                    placeholder="Example: 01712345678"
                    value="<?= e($old['phone']) ?>"
                >

                <span
                    id="sellerPhoneError"
                    class="error-message"><?= e($errors['phone']) ?></span>


                <!-- Employee ID -->
                <label for="sellerEmployee">
                    Employee ID
                </label>

                <input
                    type="text"
                    id="sellerEmployee"
                    name="employee-id"
                    placeholder="Example: SLR101"
                    value="<?= e($old['employee-id']) ?>"
                >

                <span
                    id="sellerEmployeeError"
                    class="error-message"><?= e($errors['employee-id']) ?></span>


                <!-- Experience -->
                <label for="sellerExperience">
                    Experience
                </label>

                <input
                    type="number"
                    id="sellerExperience"
                    name="experience"
                    placeholder="Years of experience"
                    value="<?= e($old['experience']) ?>"
                >

                <span
                    id="sellerExperienceError"
                    class="error-message"><?= e($errors['experience']) ?></span>


                <!-- Selling Section -->
                <label for="sellingSection">
                    Selling Section
                </label>

                <select
                    id="sellingSection"
                    name="selling-section"
                >

                    <option value="">
                        Select Selling Section
                    </option>

                    <option value="blackout" <?= selected($old['selling-section'] === 'blackout') ?>>
                        Blackout Curtains
                    </option>

                    <option value="sheer" <?= selected($old['selling-section'] === 'sheer') ?>>
                        Sheer Curtains
                    </option>

                    <option value="decorative" <?= selected($old['selling-section'] === 'decorative') ?>>
                        Decorative Curtains
                    </option>

                    <option value="all" <?= selected($old['selling-section'] === 'all') ?>>
                        All Curtain Products
                    </option>

                </select>

                <span
                    id="sellingSectionError"
                    class="error-message"><?= e($errors['selling-section']) ?></span>


                <!-- Work Shift -->
                <label>
                    Work Shift
                </label>

                <div class="seller-radio">

                    <label>

                        <input
                            type="radio"
                            name="sellerShift"
                            value="morning"
                            <?= checked($old['shift'] === 'morning') ?>
                        >

                        Morning

                    </label>

                    <label>

                        <input
                            type="radio"
                            name="sellerShift"
                            value="evening"
                            <?= checked($old['shift'] === 'evening') ?>
                        >

                        Evening

                    </label>

                </div>

                <span
                    id="sellerShiftError"
                    class="error-message"><?= e($errors['shift']) ?></span>


                <!-- Seller Responsibilities -->
                <label>
                    Seller Responsibilities
                </label>

                <div class="seller-responsibility">

                    <label>

                        <input
                            type="checkbox"
                            name="sellerResponsibility[]"
                            value="sales"
                            <?= checked(in_array('sales', $old['responsibility'], true)) ?>
                        >

                        Handle Curtain Sales

                    </label>

                    <label>

                        <input
                            type="checkbox"
                            name="sellerResponsibility[]"
                            value="orders"
                            <?= checked(in_array('orders', $old['responsibility'], true)) ?>
                        >

                        Handle Customer Orders

                    </label>

                    <label>

                        <input
                            type="checkbox"
                            name="sellerResponsibility[]"
                            value="billing"
                            <?= checked(in_array('billing', $old['responsibility'], true)) ?>
                        >

                        Prepare Customer Bills

                    </label>

                    <label>

                        <input
                            type="checkbox"
                            name="sellerResponsibility[]"
                            value="customer-service"
                            <?= checked(in_array('customer-service', $old['responsibility'], true)) ?>
                        >

                        Customer Service

                    </label>

                </div>

                <span
                    id="sellerResponsibilityError"
                    class="error-message"><?= e($errors['responsibility']) ?></span>


                <!-- Success Message -->
                <p
                    id="sellerSuccessMessage"
                    class="success-message"></p>


                <!-- Buttons -->
                <div class="seller-form-buttons">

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
