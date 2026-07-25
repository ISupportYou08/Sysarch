<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$token = $_GET['token'] ?? '';
if (empty($token)) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT pr.user_id, pr.expires_at FROM password_resets pr WHERE pr.token = :token AND pr.used = 0 LIMIT 1');
    $stmt->execute([':token' => $token]);
    $reset = $stmt->fetch();

    $tokenError = null;
    if (!$reset || strtotime($reset['expires_at']) < time()) {
        $tokenError = 'This reset link is invalid or has expired. Please request a new password reset.';
    }
} catch (PDOException $e) {
    $tokenError = 'A system error occurred. Please try again later.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - System Access</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="logo"><span>SA</span></div>
                <h1>Reset Password</h1>
                <p>Create a new password for your account</p>
            </div>
            <?php if ($tokenError): ?>
            <div class="alert alert-danger" style="display:block;"><?php echo htmlspecialchars($tokenError, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="card-footer">
                <p><a href="forgot-password.php">Request a new reset link</a></p>
            </div>
            <?php else: ?>
            <div id="error-message" class="alert alert-danger" style="display: none;"></div>
            <div id="success-message" class="alert alert-success" style="display: none;"></div>
            <form id="reset-form" autocomplete="off">
                <input type="hidden" id="token" name="token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter new password" required>
                        <button type="button" class="toggle-password" id="toggle-password" aria-label="Toggle password visibility">&#128065;</button>
                    </div>
                    <div id="password-strength" class="password-strength">
                        <div class="bar"><div class="bar-fill" id="strength-bar"></div></div>
                        <div class="label" id="strength-label">Password strength</div>
                    </div>
                    <ul class="password-requirements" id="password-reqs">
                        <li id="req-length">At least 8 characters</li>
                        <li id="req-upper">Contains uppercase letter</li>
                        <li id="req-lower">Contains lowercase letter</li>
                        <li id="req-number">Contains at least one number</li>
                        <li id="req-special">Contains at least one special character</li>
                        <li id="req-common">Not a commonly used password</li>
                    </ul>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm New Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm new password" required>
                </div>
                <button type="submit" class="btn btn-primary" id="reset-btn">
                    <span id="btn-text">Reset Password</span>
                    <span id="btn-spinner" style="display: none;"><span class="spinner"></span>Resetting...</span>
                </button>
            </form>
            <div class="card-footer">
                <p><a href="index.php">Back to Sign In</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if (!$tokenError): ?>
    <script>
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strength-bar');
        const strengthLabel = document.getElementById('strength-label');

        const reqs = {
            length: document.getElementById('req-length'),
            upper: document.getElementById('req-upper'),
            lower: document.getElementById('req-lower'),
            number: document.getElementById('req-number'),
            special: document.getElementById('req-special'),
            common: document.getElementById('req-common'),
        };

        const commonPasswords = [
            'password', 'password123', '12345678', 'admin123', 'password1',
            'qwerty123', 'abc12345', 'letmein', 'welcome1', 'monkey123',
            'dragon123', 'master123', 'passw0rd', 'p@ssw0rd',
            '123456789', 'qwerty12345', 'iloveyou', 'trustno1', 'sunshine',
            'princess', 'football', 'shadow', 'superman', 'michael',
        ];

        function checkPasswordStrength(password) {
            const lowerPw = password.toLowerCase();

            let score = 0;
            const checks = {
                length: password.length >= 8,
                upper: /[A-Z]/.test(password),
                lower: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?`~]/.test(password),
                common: !commonPasswords.includes(lowerPw),
            };

            Object.keys(checks).forEach(key => {
                reqs[key].classList.toggle('met', checks[key]);
                if (checks[key]) score++;
            });

            if (password.length === 0) {
                strengthBar.className = 'bar-fill';
                strengthLabel.textContent = 'Password strength';
                return;
            }

            if (score <= 2) {
                strengthBar.className = 'bar-fill weak';
                strengthLabel.textContent = 'Weak';
            } else if (score <= 3) {
                strengthBar.className = 'bar-fill medium';
                strengthLabel.textContent = 'Medium';
            } else {
                strengthBar.className = 'bar-fill strong';
                strengthLabel.textContent = 'Strong';
            }
        }

        passwordInput.addEventListener('input', function () {
            checkPasswordStrength(this.value);
        });

        document.getElementById('toggle-password').addEventListener('click', function () {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        });

        document.getElementById('reset-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const token = document.getElementById('token').value;
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm-password').value;
            const errorEl = document.getElementById('error-message');
            const successEl = document.getElementById('success-message');
            const btn = document.getElementById('reset-btn');
            const btnText = document.getElementById('btn-text');
            const btnSpinner = document.getElementById('btn-spinner');

            errorEl.style.display = 'none';
            successEl.style.display = 'none';

            if (!password || !confirm) {
                errorEl.textContent = 'Please enter and confirm your new password.';
                errorEl.style.display = 'block';
                return;
            }

            if (password !== confirm) {
                errorEl.textContent = 'Passwords do not match.';
                errorEl.style.display = 'block';
                return;
            }

            if (password.length < 8) {
                errorEl.textContent = 'Password must be at least 8 characters long.';
                errorEl.style.display = 'block';
                return;
            }

            btn.disabled = true;
            btnText.style.display = 'none';
            btnSpinner.style.display = 'inline';

            try {
                const response = await fetch('auth/reset-password.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token, password })
                });

                const result = await response.json();

                if (result.success) {
                    successEl.textContent = result.message;
                    successEl.style.display = 'block';
                    document.getElementById('reset-form').reset();
                    strengthBar.className = 'bar-fill';
                    strengthLabel.textContent = 'Password strength';
                    Object.values(reqs).forEach(el => el.classList.remove('met'));
                } else {
                    errorEl.textContent = result.message;
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'A connection error occurred. Please try again.';
                errorEl.style.display = 'block';
            } finally {
                btn.disabled = false;
                btnText.style.display = 'inline';
                btnSpinner.style.display = 'none';
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>
