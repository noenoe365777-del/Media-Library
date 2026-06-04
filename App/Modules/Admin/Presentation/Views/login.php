```php
<?php

$error = $error ?? '';

require BASE_PATH . '/view/Layout/header.php';

?>

<style>

.admin-login-wrapper{
    min-height:80vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
}

.admin-login-card{
    width:100%;
    max-width:500px;
    background:#ffffff;
    padding:45px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.admin-login-card h1{
    text-align:center;
    margin-bottom:10px;
    color:#2c3e50;
    font-size:42px;
    font-weight:600;
}

.admin-subtitle{
    text-align:center;
    color:#777;
    margin-bottom:30px;
}

.error-message{
    background:#ffe5e5;
    color:#dc3545;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
    font-size:14px;
}

.input-group{
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:15px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:16px;
    transition:0.3s;
}

.input-group input:focus{
    outline:none;
    border-color:#e67c7c;
    box-shadow:0 0 5px rgba(230,124,124,.3);
}

.login-btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:8px;
    background:#e67c7c;
    color:#fff;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    background:#d96c6c;
}

.admin-icon{
    text-align:center;
    font-size:50px;
    margin-bottom:15px;
}

</style>

<div class="admin-login-wrapper">

    <div class="admin-login-card">

        <div class="admin-icon">
            🔐
        </div>

        <h1>Admin Login</h1>

        <div class="admin-subtitle">
            Media Library Administration Panel
        </div>

        <?php if(!empty($error)): ?>

            <div class="error-message">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="input-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Admin Email"
                    required
                >

            </div>

            <div class="input-group">

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    required
                >

            </div>

            <button
                type="submit"
                class="login-btn"
            >
                Login
            </button>

        </form>

    </div>

</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>
```
