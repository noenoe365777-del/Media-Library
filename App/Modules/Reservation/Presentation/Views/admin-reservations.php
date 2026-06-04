<?php
$pageTitle = 'Pending Reservations';
require BASE_PATH . '/view/layout/header.php';
?>

<main class="wrapper">
    <div class="title">Reservation Requests</div>

    <?php if (!empty($reservations)): ?>
        <div class="card" style="padding:24px;">
            <table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif;">
                <thead>
                    <tr style="background:#f4f6f8; text-align:left;">
                        <th style="padding:14px 16px;">ID</th>
                        <th style="padding:14px 16px;">User</th>
                        <th style="padding:14px 16px;">Book</th>
                        <th style="padding:14px 16px;">Status</th>
                        <th style="padding:14px 16px;">Requested</th>
                        <th style="padding:14px 16px;">Paid At</th>
                        <th style="padding:14px 16px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $row): ?>
                        <?php
                            $status = strtoupper($row['status'] ?? 'PENDING');
                            $badgeStyle = match ($status) {
                                'APPROVED' => 'background:#28a745;color:#fff;',
                                'PAID' => 'background:#0069d9;color:#fff;',
                                'REJECTED' => 'background:#dc3545;color:#fff;',
                                'CANCELLED' => 'background:#6c757d;color:#fff;',
                                default => 'background:#ffc107;color:#212529;'
                            };
                        ?>
                        <tr style="border-top:1px solid #e9ecef;">
                            <td style="padding:16px;"><?= htmlspecialchars($row['reservation_id'] ?? '') ?></td>
                            <td style="padding:16px;"><?= htmlspecialchars($row['user_name'] ?? $row['user_id'] ?? '') ?></td>
                            <td style="padding:16px;"><?= htmlspecialchars($row['media_title'] ?? $row['media_id'] ?? '') ?></td>
                            <td style="padding:16px;"><span style="display:inline-block;padding:6px 12px;border-radius:999px;<?= $badgeStyle ?>"><?= htmlspecialchars($status) ?></span></td>
                            <td style="padding:16px; color:#6c757d;">
                                <?= !empty($row['reservation_date']) ? htmlspecialchars(date('d-m-Y', strtotime($row['reservation_date']))) : '-' ?>
                            </td>
                            <td style="padding:16px; color:#6c757d;">
                                <?= !empty($row['paid_at']) ? htmlspecialchars(date('d-m-Y', strtotime($row['paid_at']))) : '-' ?>
                            </td>
                            <td style="padding:16px;">
                                <?php if ($status === 'PENDING'): ?>
                                    <a href="index.php?page=reservation-approve&id=<?= (int)($row['reservation_id'] ?? 0) ?>" style="display:inline-block;padding:8px 14px;background:#28a745;color:#fff;text-decoration:none;border-radius:8px;margin-right:8px;">Approve</a>
                                    <a href="index.php?page=reservation-reject&id=<?= (int)($row['reservation_id'] ?? 0) ?>" style="display:inline-block;padding:8px 14px;background:#dc3545;color:#fff;text-decoration:none;border-radius:8px;">Reject</a>
                                <?php elseif ($status === 'PAID'): ?>
                                    <span style="color:#0069d9;font-weight:bold;">Paid</span>
                                <?php else: ?>
                                    <span style="color:#6c757d;">No action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card">
            <p>No reservation requests found.</p>
        </div>
    <?php endif; ?>
</main>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
