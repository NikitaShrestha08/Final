<div id="auth-modal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Welcome</h3>
            <button class="modal-close" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">

            <div class="auth-tabs">
                <button class="auth-tab active" data-tab="login">Sign In</button>
                <button class="auth-tab" data-tab="register">Create Account</button>
            </div>


            <form id="login-form" class="auth-form active" method="POST">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

                <div class="form-error-message alert alert-error" style="display: none;"></div>

                <div class="form-group">
                    <label class="form-label" for="login-email">Email Address</label>
                    <input type="email" id="login-email" name="email" class="form-input" placeholder="your@email.com"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" class="form-input"
                        placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Sign In</button>
            </form>


            <form id="register-form" class="auth-form" method="POST">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

                <div class="form-error-message alert alert-error" style="display: none;"></div>

                <div class="form-group">
                    <label class="form-label" for="register-name">Full Name</label>
                    <input type="text" id="register-name" name="name" class="form-input" placeholder="Name" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-email">Email Address</label>
                    <input type="email" id="register-email" name="email" class="form-input" placeholder="your@email.com"
                        required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-phone">Phone Number</label>
                    <input type="tel" id="register-phone" name="phone" class="form-input" placeholder="1234567890"
                        required pattern="\d{10}" title="Please enter exactly 10 digits">
                    <span class="form-hint">Enter 10 digits only</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-password">Password</label>
                    <input type="password" id="register-password" name="password" class="form-input"
                        placeholder="Create a password" required minlength="6">
                </div>

                <div class="form-group">
                    <label class="form-label" for="register-confirm">Confirm Password</label>
                    <input type="password" id="register-confirm" name="confirm_password" class="form-input"
                        placeholder="Confirm your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Create Account</button>
            </form>
        </div>
        <div class="modal-footer">
            <p style="color: var(--color-gray-500); font-size: 0.875rem;">
                By continuing, you agree to our Terms of Service and Privacy Policy.
            </p>
        </div>
    </div>
</div>