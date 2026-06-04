
<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Admin Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
    margin:0;
    background:#f4f6fb;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:260px;
    height:100vh;
    background: linear-gradient(180deg, #ff6b6b 0%, #ef4444 100%);
    color:white;
    box-shadow: 4px 0 20px rgba(0,0,0,.08);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.sidebar-brand{
    padding:28px 24px 16px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size: 1.3rem;
    letter-spacing: 0.02em;
    font-weight:800;
}

.sidebar-brand i{
    font-size: 1.5rem;
    color: rgba(255,255,255,.95);
}

.sidebar-menu{
    padding-top: 12px;
    flex:1;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:14px;
    color:white;
    text-decoration:none;
    padding:16px 24px;
    font-weight: 600;
    transition: background .2s ease, padding-left .2s ease;
}

.sidebar a:hover,
.sidebar a.active{
    background: rgba(255,255,255,.18);
    padding-left: 28px;
}

.sidebar .nav-footer{
    padding: 20px 24px 28px;
    border-top: 1px solid rgba(255,255,255,.15);
}

.sidebar .nav-footer a{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 0;
    color:white;
    text-decoration:none;
    font-weight:600;
    transition: color .2s ease;
}

.sidebar .nav-footer a:hover{
    color: rgba(255,255,255,.95);
}

.main{
    margin-left:260px;
}

.topbar{
    min-height: 76px;
    background:white;
    box-shadow:0 2px 12px rgba(0,0,0,.08);
}

.topbar .input-group-text,
.topbar .form-control {
    border-color: #e5e7eb;
}

.topbar .input-group-text {
    background: white;
    border-right: 0;
}

.topbar .form-control {
    border-radius: 0 50px 50px 0;
    border-left: 0;
}

.topbar .input-group .form-control:focus,
.topbar .input-group .form-control:active {
    box-shadow: none;
}

.topbar-search {
    max-width: 420px;
    width: 100%;
}

.topbar .btn {
    border-radius: 999px;
}

.avatar-box {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f4f6fb;
    color: #ef4444;
    font-size: 1.15rem;
}

.content{
    padding:32px 36px;
}

.dashboard-header {
    gap: 12px;
    padding: 22px 26px;
    background: white;
    border-radius: 22px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    margin-bottom: 24px;
}

.dashboard-header h1 {
    margin-bottom: 6px;
}

.stat-card {
    border-radius: 20px;
    min-height: 140px;
}

.stat-card .icon-box {
    width: 58px;
    height: 58px;
    border-radius: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
}

.recent-card {
    border-radius: 24px;
    overflow: hidden;
}

.recent-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
}

.recent-card .table th {
    color: #6b7280;
    font-weight: 700;
}

.new-list-item {
    border-radius: 18px;
    padding: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    margin-bottom: 14px;
}

.new-list-item:last-child {
    margin-bottom: 0;
}

.new-list-item .badge {
    font-size: 0.75rem;
    padding: 0.55rem 0.8rem;
}

.stats-label {
    color: #6b7280;
    font-size: 0.82rem;
    letter-spacing: 0.02em;
    text-transform: uppercase;
}

.dashboard-hero {
    border-radius: 24px;
    background: white;
    box-shadow: 0 22px 50px rgba(15, 23, 42, 0.07);
}

.metric-card {
    border-radius: 22px;
    overflow: hidden;
}

.metric-card .card-body {
    gap: 1rem;
}

.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.55rem;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.recent-panel,
.summary-panel {
    border-radius: 24px;
    overflow: hidden;
}

.recent-panel .card-header,
.summary-panel .card-header {
    background: white;
    border-bottom: 1px solid #f1f5f9;
}

.summary-item {
    border-bottom: 1px solid #f1f5f9;
    padding: 1rem 0;
}

.summary-item:last-child {
    border-bottom: none;
}

.status-pill {
    border-radius: 999px;
    padding: 0.45rem 0.85rem;
    font-size: 0.78rem;
    font-weight: 700;
}
</style>

</head>

<body>

<div class="sidebar">
    <div>
        <div class="sidebar-brand">
            <i class="bi bi-stack"></i>
            <span>Media Admin</span>
        </div>

        <div class="sidebar-menu">
            <a href="index.php?page=admin-dashboard" class="active">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <a href="#">
                <i class="bi bi-people"></i>
                Users
            </a>

            <a href="#">
                <i class="bi bi-book"></i>
                Media
            </a>

            <a href="#">
                <i class="bi bi-calendar-check"></i>
                Bookings
            </a>

            <a href="#">
                <i class="bi bi-gear"></i>
                Settings
            </a>
        </div>
    </div>

    <div class="nav-footer">
        <a href="#">
            <i class="bi bi-question-circle"></i>
            Help
        </a>
        <a href="index.php?page=admin-logout">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </div>
</div>

<div class="main">

<div class="topbar d-flex flex-column flex-md-row justify-content-between align-items-center px-4 py-3 gap-3">
    <div class="topbar-search">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input class="form-control" placeholder="Search..." />
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 w-100 justify-content-between justify-content-md-end">
        <a href="index.php?page=admin-dashboard" class="btn btn-danger btn-sm px-4">Add New</a>
        <button type="button" class="btn btn-light border shadow-sm p-2">
            <i class="bi bi-bell"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <div class="avatar-box">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="d-none d-sm-block text-end">
                <strong><?= htmlspecialchars($_SESSION['admin']['username'] ?? 'Admin') ?></strong>
                <div class="text-muted small">Administrator</div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    
