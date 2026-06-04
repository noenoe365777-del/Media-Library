<?php

require BASE_PATH .
'/view/layout/header.php';

?>

<h1>My Bookings</h1>

<p style="margin-bottom: 18px; color: #555;">
    You are logged in as <strong><?= htmlspecialchars($_SESSION['user']['username'] ?? 'User') ?></strong>.
    You have made <strong><?= count($bookings) ?></strong> booking(s).
</p>

<?php if (!empty($bookings)): ?>

    <?php foreach ($bookings as $booking): ?>

        <div>

            <h3>
                <?= htmlspecialchars(
                    $booking['title']
                ) ?>
            </h3>

            <p>
                Status:
                <?= htmlspecialchars(
                    $booking['status']
                ) ?>
            </p>

        </div>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>
        No bookings found.
    </p>

<?php endif; ?>

<?php

require BASE_PATH .
'/view/layout/footer.php';