
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    background:#f4f6fb;
}

.header{
    background:#fff;
    padding:25px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.header h1{
    font-size:36px;
    color:#222;
}

.header p{
    color:#666;
    margin-top:5px;
}

.logout-btn{
    background:#ff6b6b;
    color:#fff;
    text-decoration:none;
    padding:12px 25px;
    border-radius:8px;
    font-weight:bold;
}

.container{
    padding:30px;
}

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.stat-card{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
}

.stat-card h3{
    font-size:18px;
    color:#666;
    margin-bottom:10px;
}

.stat-card h2{
    font-size:40px;
    color:#222;
}

.reservation-link{
    color:#0d6efd;
    text-decoration:none;
    font-weight:bold;
}

.section{
    background:#fff;
    border-radius:15px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
}

.section h2{
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#f8f9fa;
    text-align:left;
    padding:15px;
}

table td{
    padding:15px;
    border-bottom:1px solid #eee;
}

.badge{
    padding:8px 15px;
    border-radius:20px;
    color:white;
    font-size:13px;
    font-weight:bold;
}

.pending{
    background:#ffc107;
    color:#000;
}

.approved{
    background:#28a745;
}

.paid{
    background:#0069d9;
}

.rejected{
    background:#dc3545;
}

.footer-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.action-buttons{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
}

.action-buttons a{
    text-decoration:none;
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:15px;
    border-radius:10px;
    font-weight:bold;
}

@media(max-width:1000px){

    .stats{
        grid-template-columns:repeat(2,1fr);
    }

    .footer-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:600px){

    .stats{
        grid-template-columns:1fr;
    }

    .action-buttons{
        grid-template-columns:1fr;
    }
}

</style>

</head>

<body>

<div class="header">

    <div>

        <h1>Admin Dashboard</h1>

        <p>
            Media Library Management System
        </p>

    </div>

    <a
        href="index.php?page=admin-logout"
        class="logout-btn"
    >
        Logout
    </a>

</div>

<div class="container">

    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">

            <h3>Total Users</h3>

            <h2>
                <?= $stats['users'] ?? 0 ?>
            </h2>

        </div>

        <div class="stat-card">

            <h3>Total Media</h3>

            <h2>
                <?= $stats['media'] ?? 0 ?>
            </h2>

        </div>

        <div class="stat-card">

            <h3>Total Bookings</h3>

            <h2>
                <?= $stats['bookings'] ?? 0 ?>
            </h2>

        </div>

        <div class="stat-card">

            <h3>Paid Reservations</h3>

            <h2>
                <?= $stats['paid'] ?? 0 ?>
            </h2>

        </div>

        <div class="stat-card">

            <h3>Reservation Requests</h3>

            <a
                href="index.php?page=admin-reservations"
                class="reservation-link"
            >
                Review Requests
            </a>

        </div>

    </div>

    <!-- Recent Reservations -->

    <div class="section">

        <h2>Recent Reservations</h2>

        <table>

            <thead>

            <tr>

                <th>User</th>
                <th>Title</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>

            </tr>

            </thead>

            <tbody>

            <?php foreach($recentReservations as $row): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($row['username']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['title']) ?>

                    </td>

                    <td>

<?php

$type = $row['media_type'] ?? '';

$icon = match($type){
    'Books'  => '📚',
    'Movies' => '🎬',
    'Music'  => '🎵',
    default  => '📁'
};

$color = match($type){
    'Books'  => '#3498db',
    'Movies' => '#9b59b6',
    'Music'  => '#e67e22',
    default  => '#95a5a6'
};

?>

<span style="
    display:inline-block;
    background:<?= $color ?>;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
">
    <?= $icon ?> <?= htmlspecialchars($type) ?>
</span>

</td>


                    <td>

                        <?php if($row['status']=='Pending'): ?>

                            <span class="badge pending">
                                Pending
                            </span>

                        <?php elseif($row['status']=='Approved'): ?>

                            <span class="badge approved">
                                Approved
                            </span>

                        <?php elseif($row['status']=='Paid'): ?>

                            <span class="badge paid">
                                Paid
                            </span>

                        <?php else: ?>

                            <span class="badge rejected">
                                Rejected
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= $row['reservation_date'] ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <!-- Recent Payments -->

    <div class="section">

        <h2>Recent Payments</h2>

        <?php if (!empty($recentPaidReservations)): ?>

        <table>

            <thead>

            <tr>

                <th>User</th>
                <th>Title</th>
                <th>Type</th>
                <th>Status</th>
                <th>Paid At</th>

            </tr>

            </thead>

            <tbody>

            <?php foreach($recentPaidReservations as $row): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($row['username']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['title']) ?>
                    </td>

                    <td>

<?php

$type = $row['media_type'] ?? '';

$icon = match($type){
    'Books'  => '📚',
    'Movies' => '🎬',
    'Music'  => '🎵',
    default  => '📁'
};

$color = match($type){
    'Books'  => '#3498db',
    'Movies' => '#9b59b6',
    'Music'  => '#e67e22',
    default  => '#95a5a6'
};

?>

<span style="
    display:inline-block;
    background:<?= $color ?>;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
">
    <?= $icon ?> <?= htmlspecialchars($type) ?>
</span>

</td>

                    <td>
                        <span class="badge paid">
                            Paid
                        </span>
                    </td>

                    <td>
                        <?= !empty($row['paid_at']) ? htmlspecialchars($row['paid_at']) : '-' ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <?php else: ?>

            <p>No recent payments found.</p>

        <?php endif; ?>

    </div>

    <!-- Recent Activity -->

    <div class="section">

        <h2>Recent Admin Activity</h2>

        <table>

            <thead>

            <tr>

                <th>Admin</th>
                
                <th>Title</th>
                <th>Type</th>
                <th>Action</th>
                <th>Date</th>

            </tr>

            </thead>

            <tbody>

            <?php foreach($recentActivity as $row): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($row['admin_name']) ?>
                    </td>

<td>
                        <?= htmlspecialchars($row['title']) ?>
                    </td>

                    <td>

<?php

$type = $row['media_type'] ?? '';



switch ($type) {

    case 'Books':
        $icon = '📚';
        $color = '#3498db';
        break;

    case 'Movies':
        $icon = '🎬';
        $color = '#9b59b6';
        break;

    case 'Music':
        $icon = '🎵';
        $color = '#e67e22';
        break;

    default:
        $icon = '📁';
        $color = '#95a5a6';
}

?>

<span style="
    background:<?= $color ?>;
    color:white;
    padding:8px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
">
    <?= $icon ?> <?= htmlspecialchars($type) ?>
</span>



</td>

               

                    <td>

                        <?php if($row['status']=='Approved'): ?>

                            <span class="badge approved">
                                Approved
                            </span>

                        <?php else: ?>

                            <span class="badge rejected">
                                Rejected
                            </span>

                        <?php endif; ?>

                    </td>

                         <td>
                        <?= $row['approved_at'] ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <!-- Quick Actions -->

    <div class="section">

        <h2>Quick Actions</h2>

        <div class="action-buttons">

            <a href="index.php?page=catalog">
                Manage Media
            </a>

            <a href="index.php?page=admin-reservations">
                Manage Reservations
            </a>

            <a href="<?= BASE_URL ?>/Public/index.php?page=admin-invoices">
                Manage Invoices
            </a>

            <a href="index.php?page=users">
                Manage Users
            </a>

        </div>

    </div>

</div>

</body>
</html>

