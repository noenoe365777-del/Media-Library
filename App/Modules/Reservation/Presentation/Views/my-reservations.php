<?php
$pageTitle = 'My Reservations';
require BASE_PATH . '/view/layout/header.php';
?>

<style>
.reservation-container{
    max-width:1200px;
    margin:40px auto;
    padding:20px;
}

.reservation-header{
    margin-bottom:25px;
}

.reservation-header h2{
    margin:0;
    font-size:32px;
    color:#2c3e50;
}

.reservation-header p{
    color:#7f8c8d;
    margin-top:8px;
}

.reservation-card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    overflow:hidden;
}

.reservation-table{
    width:100%;
    border-collapse:collapse;
}

.reservation-table th{
    background:#f8f9fa;
    padding:18px;
    text-align:left;
    font-size:15px;
    font-weight:600;
    color:#495057;
}

.reservation-table td{
    padding:18px;
    border-top:1px solid #ececec;
}

.reservation-table tr:hover{
    background:#fafafa;
}

.badge-status{
    padding:8px 14px;
    border-radius:30px;
    color:white;
    font-size:13px;
    font-weight:bold;
}

.badge-pending{
    background:#f0ad4e;
}

.badge-approved{
    background:#28a745;
}

.badge-paid{
    background:#0069d9;
}

.badge-rejected{
    background:#dc3545;
}

.notification-card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.notify{
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
    font-weight:500;
}

.approved{
    background:#d4edda;
    color:#155724;
}

.rejected{
    background:#f8d7da;
    color:#721c24;
}

.btn-view{
    background:#0d6efd;
    color:white;
    text-decoration:none;
    padding:10px 16px;
    border-radius:8px;
    font-size:14px;
}

.btn-view:hover{
    background:#0b5ed7;
}

.empty-box{
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.browse-btn{
    display:inline-block;
    margin-top:15px;
    background:#ef7d7d;
    color:white;
    padding:12px 20px;
    border-radius:8px;
    text-decoration:none;
}
</style>

<div class="reservation-container">

<div class="reservation-header">
    <h2> Reservations Activity</h2>
    <p>Track your reservation requests and admin decisions.</p>
</div>

<?php if(!empty($notifications)): ?>

<div class="notification-card">

    <h3>🔔 Reservation Updates</h3>

    <?php foreach($notifications as $n): ?>

        <?php if($n['status'] === 'Paid'): ?>

            <div class="notify approved">
                ✅ Your reservation for
                <strong>
                    <?= htmlspecialchars($n['title']) ?>
                </strong>
                is paid and ready for pickup.
            </div>

        <?php elseif($n['status'] === 'Approved'): ?>

            <div class="notify approved">
                ✅ Your reservation for
                <strong>
                    <?= htmlspecialchars($n['title']) ?>
                </strong>
                was approved. Please pay now to complete it.
            </div>

        <?php else: ?>

            <div class="notify rejected">
                ❌ Your reservation for
                <strong>
                    <?= htmlspecialchars($n['title']) ?>
                </strong>
                was rejected.
            </div>

        <?php endif; ?>

    <?php endforeach; ?>

</div>

<?php endif; ?>


<?php if(!empty($reservations)): ?>

    <div class="reservation-card">

        <table class="reservation-table">

            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Reservation Date</th>
                    <th>Admin Decision</th>
                    <th>Payment</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($reservations as $row): ?>

                <?php

                $status = $row['status'] ?? 'Pending';

                $badgeClass = match($status){
                    'Approved' => 'badge-approved',
                    'Paid' => 'badge-paid',
                    'Rejected' => 'badge-rejected',
                    default => 'badge-pending'
                };

                ?>

                <tr>

                   <td>
    <?= htmlspecialchars($row['media_title'] ?? 'Unknown') ?>
</td>
<td>

<?php

$type = trim($row['media_type'] ?? '');

switch ($type) {
    case 'Books':
        $icon = '📚';
        $typeColor = '#3498db';
        break;

    case 'Movies':
        $icon = '🎬';
        $typeColor = '#9b59b6';
        break;

    case 'Music':
        $icon = '🎵';
        $typeColor = '#e67e22';
        break;

    default:
        $icon = '📁';
        $typeColor = '#95a5a6';
        break;
}

?>

<span style="
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:<?= $typeColor ?>;
    color:white;
    padding:8px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
    min-width:90px;
    justify-content:center;
">
    <?= $icon ?>
    <?= htmlspecialchars($type) ?>
</span>

</td>

                    <td>
                        <span class="badge-status <?= $badgeClass ?>">
                            <?= htmlspecialchars($status) ?>
                        </span>
                    </td>

                    <td>
                        <?= !empty($row['reservation_date'])
                            ? date('d M Y H:i', strtotime($row['reservation_date']))
                            : '-' ?>
                    </td>

                    <td>

                        <?php if(!empty($row['approved_at'])): ?>

                            <?= date(
                                'd M Y H:i',
                                strtotime($row['approved_at'])
                            ) ?>

                        <?php else: ?>

                            <span style="color:#999;">
                                Waiting for Admin
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?php if ($status === 'Paid'): ?>

                            <span style="color:#28a745;font-weight:bold;">
                                Paid
                            </span>

                        <?php elseif ($status === 'Approved'): ?>

                            <span style="color:#007bff;font-weight:bold;">
                                Ready to pay
                            </span>

                        <?php else: ?>

                            <span style="color:#6c757d;">
                                -
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?php if ($status === 'Approved' && !empty($row['reservation_id'])): ?>

                            <a
                                class="btn-view"
                                href="<?= BASE_URL ?>/checkout.php?reservation_id=<?= (int)$row['reservation_id'] ?>">
                                Pay Now
                            </a>

                        <?php elseif ($status === 'Paid' && !empty($row['reservation_id'])): ?>

                            <a
                                class="btn-view"
                                href="<?= BASE_URL ?>/Public/index.php?page=invoice&reservation_id=<?= (int)$row['reservation_id'] ?>">
                                View Invoice
                            </a>

                        <?php elseif ($status === 'Rejected'): ?>

                            <span style="color:#dc3545;font-weight:bold;">
                                Rejected
                            </span>

                        <?php else: ?>

                            <span style="color:#f0ad4e;font-weight:bold;">
                                Pending Approval
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php else: ?>

    <div class="empty-box">

        <h3>No Reservations Yet</h3>

        <p>
            You have not reserved any items yet.
        </p>

        <a
            class="browse-btn"
            href="index.php?page=catalog">
            Browse Catalog
        </a>

    </div>

<?php endif; ?>




</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>