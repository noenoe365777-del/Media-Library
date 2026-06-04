<?php

declare(strict_types=1);

use App\Shared\Core\Session;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>

        <?= htmlspecialchars($pageTitle ?? 'Media Library') ?>

    </title>

    <!-- MAIN CSS -->
    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>/css/style.css"
    >

    <!-- FONT AWESOME -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <style>

        /**
         * ICON SPACING
         */
        .nav a i {

            margin-right: 6px;

        }

    </style>

</head>

<body>

<div class="page-container">

<div class="content">

<header class="header">

    <div class="wrapper">

        <!-- LOGO -->
        <h1 class="logo">

            <a href="<?= BASE_URL ?>/Public/index.php">

                <img
                    src="<?= BASE_URL ?>/img/Brand-title.png"
                    alt="Media Library"
                >

            </a>

        </h1>

        <!-- NAVIGATION -->
        <ul class="nav">

            <!-- BOOKS -->
            <li class="<?= ($section ?? '') === 'books' ? 'on' : '' ?>">

                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=books">

                    <img src="<?= BASE_URL ?>/img/book.png">

                    Books

                </a>

            </li>

            <!-- MOVIES -->
            <li class="<?= ($section ?? '') === 'movies' ? 'on' : '' ?>">

                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=movies">

                    <img src="<?= BASE_URL ?>/img/movie.png">

                    Movies

                </a>

            </li>

            <!-- MUSIC -->
            <li class="<?= ($section ?? '') === 'music' ? 'on' : '' ?>">

                <a href="<?= BASE_URL ?>/Public/index.php?page=catalog&cat=music">

                    <img src="<?= BASE_URL ?>/img/music.png">

                    Music

                </a>

            </li>

            <!-- SUGGEST -->
            <li class="<?= ($section ?? '') === 'suggest' ? 'on' : '' ?>">

                <a href="<?= BASE_URL ?>/Public/index.php?page=suggest">

                    <img src="<?= BASE_URL ?>/img/suggestion.png">

                    Suggest

                </a>

            </li>

            <?php if (Session::has('user')): ?>

                <li class="<?= ($section ?? '') === 'my-reservations' ? 'on' : '' ?>">

                    <a href="<?= BASE_URL ?>/Public/index.php?page=my-reservations">

                        <i class="fa-solid fa-calendar-check"></i>

                        My Reservations

                    </a>

                </li>

                <li class="<?= ($section ?? '') === 'my-invoices' ? 'on' : '' ?>">

                    <a href="<?= BASE_URL ?>/Public/index.php?page=my-invoices">

                        <i class="fa-solid fa-file-invoice-dollar"></i>

                        My Invoices

                    </a>

                </li>

                <!-- USERNAME -->
                <?php

                    /**
                     * SAFE USERNAME
                     */
                    $username =

                        Session::get(
                            'user',
                            []
                        )['username']

                        ?? 'Guest';

                ?>

                <!-- USERNAME -->
                <li>

                    <a href="#">

                        <i class="fa-solid fa-user"></i>

                        <?= htmlspecialchars($username) ?>

                    </a>

                </li>

                <!-- LOGOUT -->
                <li>

                    <a href="<?= BASE_URL ?>/Public/index.php?page=logout">

                        <i class="fa-solid fa-right-from-bracket"></i>

                        Logout

                    </a>

                </li>

            <!-- USER NOT LOGGED IN -->
            <?php else: ?>

                <!-- LOGIN -->
                <li class="<?= ($section ?? '') === 'login' ? 'on' : '' ?>">

                    <a href="<?= BASE_URL ?>/Public/index.php?page=login">

                        <i class="fa-solid fa-right-to-bracket"></i>

                        Login

                    </a>

                </li>

                <!-- REGISTER -->
                <li class="<?= ($section ?? '') === 'register' ? 'on' : '' ?>">

                    <a href="<?= BASE_URL ?>/Public/index.php?page=register">

                        <i class="fa-solid fa-user-plus"></i>

                        Register

                    </a>

                </li>

            <?php endif; ?>

        </ul>

    </div>

</header>

<!-- FLASH SUCCESS MESSAGE -->
<?php if ($success = Session::flash('success')): ?>

    <div class="wrapper">

        <div class="alert success">

            <?= htmlspecialchars($success) ?>

        </div>

    </div>

<?php endif; ?>

<!-- FLASH ERROR MESSAGE -->
<?php if ($error = Session::flash('error')): ?>

    <div class="wrapper">

        <div class="alert error">

            <?= htmlspecialchars($error) ?>

        </div>

    </div>

<?php endif; ?>

<!-- SEARCH BAR -->
<?php if (empty($hideSearch)): ?>

<div class="search">

    <div class="wrapper">

        <form
            method="get"
            action="<?= BASE_URL ?>/Public/index.php"
        >

            <input
                type="hidden"
                name="page"
                value="catalog"
            >

            <?php if (!empty($section)): ?>

                <input
                    type="hidden"
                    name="cat"
                    value="<?= htmlspecialchars($section) ?>"
                >

            <?php endif; ?>

            <label for="s">

                Search:

            </label>

            <input
                type="text"
                name="s"
                id="s"
            >

            <input
                type="submit"
                value="Go"
            >

        </form>

    </div>

</div>

<?php endif; ?>

<main id="content">