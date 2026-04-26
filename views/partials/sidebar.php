<?php
// Gather sidebar stats
include_once __DIR__ . "/../../db.php";
$total      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM watchlist"))[0];
$watching   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM watchlist WHERE status='Watching'"))[0];
$completed  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM watchlist WHERE status='Completed'"))[0];
$plan       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM watchlist WHERE status='Plan to Watch'"))[0];
?>

<div class="sidebar">
    <div class="sidebar-logo">
        <h1>Watch<span>List</span></h1>
        <p>My Personal Tracker</p>
    </div>

    <nav>
        <div class="nav-label">Menu</div>
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <span class="icon">🎬</span> All Shows
        </a>
        <a href="create.php">
            <span class="icon">➕</span> Add New
        </a>

        <div class="nav-label">Filter by Status</div>
        <a href="index.php?status=Watching">
            <span class="icon">▶️</span> Watching
        </a>
        <a href="index.php?status=Completed">
            <span class="icon">✅</span> Completed
        </a>
        <a href="index.php?status=Plan+to+Watch">
            <span class="icon">📋</span> Plan to Watch
        </a>
        <a href="index.php?status=Dropped">
            <span class="icon">❌</span> Dropped
        </a>
    </nav>

    <div class="sidebar-stats">
        <div class="stat-item"><span class="label">Total</span><span class="val"><?php echo $total; ?></span></div>
        <div class="stat-item"><span class="label">Watching</span><span class="val" style="color:var(--watching)"><?php echo $watching; ?></span></div>
        <div class="stat-item"><span class="label">Completed</span><span class="val" style="color:var(--completed)"><?php echo $completed; ?></span></div>
        <div class="stat-item"><span class="label">Plan to Watch</span><span class="val" style="color:var(--plan)"><?php echo $plan; ?></span></div>
    </div>
</div>