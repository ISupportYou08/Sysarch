<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - System Access</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="logo"><span>SA</span></div>
                <h1>Forgot Password</h1>
                <p>Enter your email to reset your password</p>
            </div>
            <div id="error-message" class="alert alert-danger" style="display: none;"></div>
            <div id="success-message" class="alert alert-success" style="display: none;"></div>
            <form id="forgot-form" autocomplete="off">
                <div class="form-group">
                    <label for="email">Registered Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your registered email" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary" id="submit-btn">
                    <span id="btn-text">Send Reset Link</span>
                    <span id="btn-spinner" style="display: none;"><span class="spinner"></span>Sending...</span>
                </button>
            </form>
            <div class="card-footer">
                <p><a href="index.php">Back to Sign In</a></p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('forgot-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const errorEl = document.getElementById('error-message');
            const successEl = document.getElementById('success-message');
            const btn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnSpinner = document.getElementById('btn-spinner');

            errorEl.style.display = 'none';
            successEl.style.display = 'none';

            if (!email) {
                errorEl.textContent = 'Please enter your registered email address.';
                errorEl.style.display = 'block';
                return;
            }

            btn.disabled = true;
            btnText.style.display = 'none';
            btnSpinner.style.display = 'inline';

            try {
                const response = await fetch('auth/forgot-password.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email })
                });

                const result = await response.json();

                if (result.success) {
                    successEl.innerHTML = result.message;
                    successEl.style.display = 'block';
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
</body>
</html>
