<section class="customer-register-section">

        <div class="customer-register-box">

            <h2>Customer Registration</h2>

            <p>Your account is active after registration.</p>


            <form
                id="customerForm"
                action="?page=register&amp;role=customer&amp;product=<?= positiveId(query('product')) ?>"
                method="post"
                novalidate
            >
                <?= csrf() ?>
                <?php if (!empty($errors)): ?>
                    <?php if (array_filter($errors)): ?><p class="alert" role="alert"><?= e($errors['form'] ?? 'Check the highlighted fields and re-enter your password.') ?></p><?php endif ?>
                <?php endif ?>

                <!-- Full Name -->

                <label for="customerFullname">
                    Full Name
                </label>

                <input
                    type="text"
                    id="customerFullname"
                    name="fullname"
                    placeholder="Enter your full name"
                    value="<?= e($old['fullname']) ?>"
                >

                <span
                    id="customerNameError"
                    class="error-message"><?= e($errors['fullname']) ?></span>


                <!-- Email -->

                <label for="customerEmail">
                    Email
                </label>

                <input
                    type="email"
                    id="customerEmail"
                    name="email"
                    placeholder="name@gmail.com"
                    value="<?= e($old['email']) ?>"
                >

                <span
                    id="customerEmailError"
                    class="error-message"><?= e($errors['email']) ?></span>


                <!-- Password -->

                <label for="customerPassword">
                    Password
                </label>

                <div class="customer-password-box">

                    <input
                        type="password"
                        id="customerPassword"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        id="customerTogglePassword"
                        class="customer-eye-btn">
                        Show
                    </button>

                </div>

                <span
                    id="customerPasswordError"
                    class="error-message"><?= e($errors['password']) ?></span>

                <span
                    id="customerPasswordStrength"
                    class="password-strength">
                </span>


                <!-- Phone Number -->

                <label for="customerPhone">
                    Phone Number
                </label>

                <input
                    type="tel"
                    id="customerPhone"
                    name="phone"
                    placeholder="Example: 01712345678"
                    value="<?= e($old['phone']) ?>"
                >

                <span
                    id="customerPhoneError"
                    class="error-message"><?= e($errors['phone']) ?></span>


                <!-- Delivery Address -->

                <label for="customerAddress">
                    Delivery Address
                </label>

                <textarea
                    id="customerAddress"
                    name="address"
                    rows="3"
                    placeholder="Enter delivery address"
                ><?= e($old['address']) ?></textarea>

                <span
                    id="customerAddressError"
                    class="error-message"><?= e($errors['address']) ?></span>


                <!-- Curtain Type -->

                <label for="curtainType">
                    Preferred Curtain Type
                </label>

                <select
                    id="curtainType"
                    name="curtain-type"
                >

                    <option value="">
                        Select Curtain Type
                    </option>

                    <option value="blackout" <?= selected($old['curtain-type'] === 'blackout') ?>>
                        Blackout Curtain
                    </option>

                    <option value="sheer" <?= selected($old['curtain-type'] === 'sheer') ?>>
                        Sheer Curtain
                    </option>

                    <option value="thermal" <?= selected($old['curtain-type'] === 'thermal') ?>>
                        Thermal Curtain
                    </option>

                    <option value="decorative" <?= selected($old['curtain-type'] === 'decorative') ?>>
                        Decorative Curtain
                    </option>

                </select>

                <span
                    id="curtainTypeError"
                    class="error-message"><?= e($errors['curtain-type']) ?></span>


                <!-- Preferred Color -->

                <label for="customerColor">
                    Preferred Color
                </label>

                <input
                    type="text"
                    id="customerColor"
                    name="color"
                    placeholder="Example: White, Orange, Blue"
                    value="<?= e($old['color']) ?>"
                >

                <span
                    id="customerColorError"
                    class="error-message"><?= e($errors['color']) ?></span>


                <!-- Installation Service -->

                <label>
                    Need Installation Service?
                </label>

                <div class="customer-radio">

                    <label>

                        <input
                            type="radio"
                            name="installation"
                            value="yes"
                            <?= checked($old['installation'] === 'yes') ?>
                        >

                        Yes

                    </label>


                    <label>

                        <input
                            type="radio"
                            name="installation"
                            value="no"
                            <?= checked($old['installation'] === 'no') ?>
                        >

                        No

                    </label>

                </div>

                <span
                    id="installationError"
                    class="error-message"><?= e($errors['installation']) ?></span>


                <!-- Service Preferences -->

                <label>
                    Service Preferences
                </label>

                <div class="customer-preference">

                    <label>

                        <input
                            type="checkbox"
                            name="customerPreference[]"
                            value="custom-design"
                            <?= checked(in_array('custom-design', $old['preference'], true)) ?>
                        >

                        Custom Curtain Design

                    </label>


                    <label>

                        <input
                            type="checkbox"
                            name="customerPreference[]"
                            value="home-delivery"
                            <?= checked(in_array('home-delivery', $old['preference'], true)) ?>
                        >

                        Home Delivery

                    </label>


                    <label>

                        <input
                            type="checkbox"
                            name="customerPreference[]"
                            value="measurement-service"
                            <?= checked(in_array('measurement-service', $old['preference'], true)) ?>
                        >

                        Window Measurement Service

                    </label>

                </div>

                <span
                    id="preferenceError"
                    class="error-message"><?= e($errors['preference']) ?></span>


                <!-- Success Message -->

                <p
                    id="customerSuccessMessage"
                    class="success-message"></p>


                <!-- Buttons -->

                <div class="customer-form-buttons">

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
