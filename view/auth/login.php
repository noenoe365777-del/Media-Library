<?php

use App\Shared\Core\Session;

$pageTitle = 'Login';

$section = 'login';

$hideSearch = true;

// Include Header
require BASE_PATH . '/view/layout/header.php';

?>

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        padding: 40px 20px;
        background: #f0f2f5;
    }

    .login-container {
        background: #ffffff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
    }

    .login-container h1 {
        color: #333333;
        margin-bottom: 24px;
        font-size: 28px;
        font-weight: 600;
        text-align: center;
    }

    .error-message {
        color: #dc3545;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }

    .input-group {
        margin-bottom: 20px;
    }

    .input-group input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #cccccc;
        border-radius: 6px;
        font-size: 16px;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
    }

    .input-group input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
    }

    .field-error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
        font-weight: 500;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #ef7d7d;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .register-link {
        margin-top: 20px;
        text-align: center;
        font-size: 14px;
    }

    .register-link a {
        color: #ef7d7d;
        text-decoration: none;
        font-weight: 500;
    }

    .register-link a:hover {
        text-decoration: underline;
    }
</style>

<div class="login-wrapper">

    <div class="login-container">

        <h1>Login</h1>

        <!-- GENERAL ERROR -->
        <?php if (!empty($errors['general'])): ?>

            <div class="error-message">

                <?= htmlspecialchars($errors['general'][0] ?? '') ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <!-- EMAIL -->
            <div class="input-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                >

                <?php if (!empty($errors['email'])): ?>

                    <span class="field-error">

                        <?= htmlspecialchars($errors['email'][0] ?? '') ?>

                    </span>

                <?php endif; ?>

            </div>

            <!-- PASSWORD -->
            <div class="input-group">

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                >

                <?php if (!empty($errors['password'])): ?>

                    <span class="field-error">

                        <?= htmlspecialchars($errors['password'][0] ?? '') ?>

                    </span>

                <?php endif; ?>

            </div>

            <!-- BUTTON -->
            <button type="submit">

                Login

            </button>

        </form>

        <div class="register-link">

            <a href="<?= BASE_URL ?>/Public/index.php?page=register">

                Don't have an account? Register

            </a>

        </div>

    </div>

</div>

<?php

require BASE_PATH . '/view/layout/footer.php';

?>