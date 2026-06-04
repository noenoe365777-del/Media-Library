<?php

require BASE_PATH . '/view/layout/header.php';
require_once BASE_PATH . '/App/Shared/Core/CustomPath.php';

?>

<main class="wrapper">

    <h2 class="title">
        May we suggest something?
    </h2>

    <ul class="catalog">

        <?php if (!empty($random)): ?>

            <?php foreach ($random as $item): ?>

                <li class="catalog-item">

                    <a href="<?= BASE_URL ?>/Public/index.php?page=details&id=<?= (int)$item['media_id'] ?>">

                        <?php if (!empty($item['img'])): ?>

                            <img
                                src="<?= BASE_URL ?>/<?= htmlspecialchars($item['img']) ?>"
                                alt="<?= htmlspecialchars($item['title']) ?>"
                            >

                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($item['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($item['category']) ?>
                        </p>

                    </a>

                </li>

            <?php endforeach; ?>

        <?php else: ?>

            <li>No media found.</li>

        <?php endif; ?>

    </ul>

</main>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>