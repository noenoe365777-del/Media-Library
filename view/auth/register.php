
<?php

use App\Shared\Core\Session;

$pageTitle = 'Register';

$section = 'register';

$hideSearch = true;

/**
 * FLASH DATA
 */
$errors = $errors ?? Session::get('errors', []);

$old = Session::get('old', []);

$success = Session::get('success');

/**
 * INCLUDE HEADER
 */
require BASE_PATH . '/view/layout/header.php';

?>

<style>

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .register-wrapper {
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        padding: 40px 20px;
    }

    .auth-box {
        background: #ffffff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 440px;
    }

    .auth-box h1 {
        color: #333333;
        margin-bottom: 24px;
        font-size: 28px;
        font-weight: 600;
        text-align: center;
    }

    .success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }

    .error-general {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .auth-box input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #cccccc;
        border-radius: 6px;
        font-size: 15px;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
    }

    .auth-box input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
    }

    .error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
        font-weight: 500;
    }

    small {
        display: block;
        margin-top: 6px;
        color: #6c757d;
        font-size: 12px;
        line-height: 1.5;
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 4px;
        border-left: 3px solid #6c757d;
    }

    .auth-box button {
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
        margin-top: 10px;
    }

    .login-link {
        margin-top: 24px;
        text-align: center;
        font-size: 14px;
    }

    .login-link a {
        color: #ef7d7d;
        text-decoration: none;
        font-weight: 500;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

</style>

<div class="register-wrapper">

    <div class="auth-box">

        <h1>Register</h1>

        <!-- SUCCESS -->
        <?php if ($success): ?>

            <div class="success">

                <?= htmlspecialchars($success) ?>

            </div>

        <?php endif; ?>

        <!-- GENERAL ERROR -->
        <?php if (!empty($errors['general'])): ?>

            <div class="error-general">

                <?= htmlspecialchars($errors['general'][0]) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <!-- USERNAME -->
            <div class="form-group">

                <input
                    type="text"
                    name="username"
                    placeholder="Username"
                    value="<?= htmlspecialchars($old['username'] ?? '') ?>"
                >

                <?php if (!empty($errors['username'])): ?>

                    <span class="error">

                        <?= htmlspecialchars($errors['username'][0]) ?>

                    </span>

                <?php endif; ?>

            </div>

            <!-- EMAIL -->
            <div class="form-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                >

                <?php if (!empty($errors['email'])): ?>

                    <span class="error">

                        <?= htmlspecialchars($errors['email'][0]) ?>

                    </span>

                <?php endif; ?>

            </div>

            <!-- PASSWORD -->
            <div class="form-group">

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                >

                <small>

                    <strong>Password must contain:</strong><br>

                    Uppercase, lowercase, number,
                    special character,
                    and minimum 8 characters.

                </small>

                <?php if (!empty($errors['password'])): ?>

                    <span class="error">

                        <?= htmlspecialchars($errors['password'][0]) ?>

                    </span>

                <?php endif; ?>

            </div>

            <!-- SUBMIT -->
            <button type="submit">

                Register

            </button>

        </form>

        <div class="login-link">

            <a href="<?= BASE_URL ?>/Public/index.php?page=login">

                Already have an account? Log in

            </a>

        </div>

    </div>

</div>

<?php

require BASE_PATH . '/view/layout/footer.php';

?>
```
