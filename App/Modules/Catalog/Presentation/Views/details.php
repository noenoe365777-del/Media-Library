<?php

namespace App\Modules\Catalog\Presentation\Views;

?>

<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<div class="section page">
    <div class="wrapper">

        <?php require BASE_PATH . '/view/partials/breadcrumbs.php'; ?>

        <div class="media-container">

            <div class="media-picture">
                <img
                    src="<?= BASE_URL . '/' . htmlspecialchars($item['img'] ?? ''); ?>"
                    alt="<?= htmlspecialchars($item['title'] ?? ''); ?>"
                />
            </div>

            <div class="media-details">

                <h1>
                    <?= htmlspecialchars($item["title"] ?? ''); ?>
                </h1>

                <table>

                    <tr>
                        <th>Category</th>
                        <td>
                            <?= htmlspecialchars($item["category"] ?? ''); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Genre</th>
                        <td>
                            <?= htmlspecialchars($item["genre"] ?? ''); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Format</th>
                        <td>
                            <?= htmlspecialchars($item["format"] ?? ''); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Year</th>
                        <td>
                            <?= htmlspecialchars($item["year"] ?? ''); ?>
                        </td>
                    </tr>

                    <?php if (
                        strtolower($item["category"] ?? '') === "books"
                    ): ?>

                        <tr>
                            <th>Authors</th>
                            <td>
                                <?= htmlspecialchars(
                                    implode(", ", $item["author"] ?? [])
                                ); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Publisher</th>
                            <td>
                                <?= htmlspecialchars(
                                    $item["publisher"] ?? ''
                                ); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>ISBN</th>
                            <td>
                                <?= htmlspecialchars(
                                    $item["isbn"] ?? ''
                                ); ?>
                            </td>
                        </tr>

                    <?php elseif (
                        strtolower($item["category"] ?? '') === "movies"
                    ): ?>

                        <tr>
                            <th>Director</th>
                            <td>
                                <?= htmlspecialchars(
                                    implode(", ", $item["director"] ?? [])
                                ); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Stars</th>
                            <td>
                                <?= htmlspecialchars(
                                    implode(", ", $item["star"] ?? [])
                                ); ?>
                            </td>
                        </tr>

                    <?php elseif (
                        strtolower($item["category"] ?? '') === "music"
                    ): ?>

                        <tr>
                            <th>Artist</th>
                            <td>
                                <?= htmlspecialchars(
                                    implode(", ", $item["artist"] ?? [])
                                ); ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                </table>

                <!-- RESERVATION BUTTON -->
                <div style="margin-top:20px;">

                    <?php if (isset($_SESSION['user'])): ?>

                        <a
                            href="index.php?page=reservation-create&media_id=<?= (int)($item['media_id'] ?? 0); ?>"
                            style="
                                display:inline-block;
                                padding:10px 20px;
                                background:#28a745;
                                color:#fff;
                                text-decoration:none;
                                border-radius:5px;
                            "
                        >
                            Reserve Now
                        </a>

                    <?php else: ?>

                        <a
                            href="index.php?page=login"
                            style="
                                display:inline-block;
                                padding:10px 20px;
                                background:#007bff;
                                color:#fff;
                                text-decoration:none;
                                border-radius:5px;
                            "
                        >
                            Login to Reserve
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>
</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>