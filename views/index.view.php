<?php include "views/partials/header.php"; ?>
<?php include "views/partials/sidebar.php"; ?>

<div class="main">

    <div class="topbar">
        <h2>🎬 My Watchlist</h2>
        <div class="topbar-actions">
            <a href="create.php" class="btn btn-primary">＋ Add Show</a>
        </div>
    </div>

    <div class="content">

        <!-- Filter Bar -->
        <div class="filter-bar">
            <!-- Genre filters -->
            <a href="index.php" class="filter-chip <?php echo (!isset($_GET['genre']) && !isset($_GET['status'])) ? 'active' : ''; ?>">All</a>

            <?php
            $genres = mysqli_query($conn, "SELECT DISTINCT genre FROM watchlist ORDER BY genre");
            while ($g = mysqli_fetch_assoc($genres)):
                $active = (isset($_GET['genre']) && $_GET['genre'] == $g['genre']) ? 'active' : '';
            ?>
            <a href="index.php?genre=<?php echo urlencode($g['genre']); ?><?php echo isset($_GET['status']) ? '&status='.urlencode($_GET['status']) : ''; ?>"
               class="filter-chip <?php echo $active; ?>">
               <?php echo $g['genre']; ?>
            </a>
            <?php endwhile; ?>

            <div class="filter-sep"></div>

            <!-- Status filters -->
            <?php foreach(['Watching','Completed','Plan to Watch','Dropped'] as $s):
                $active = (isset($_GET['status']) && $_GET['status'] == $s) ? 'active' : '';
            ?>
            <a href="index.php?status=<?php echo urlencode($s); ?><?php echo isset($_GET['genre']) ? '&genre='.urlencode($_GET['genre']) : ''; ?>"
               class="filter-chip <?php echo $active; ?>">
               <?php echo $s; ?>
            </a>
            <?php endforeach; ?>

            <!-- Search -->
            <form class="search-box" method="GET">
                <?php if(isset($_GET['genre'])): ?><input type="hidden" name="genre" value="<?php echo htmlspecialchars($_GET['genre']); ?>"><?php endif; ?>
                <?php if(isset($_GET['status'])): ?><input type="hidden" name="status" value="<?php echo htmlspecialchars($_GET['status']); ?>"><?php endif; ?>
                <input type="text" name="search" placeholder="Search title..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            </form>
        </div>

        <!-- Table -->
        <div class="table-wrap">
            <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="empty-state">
                <div class="icon">🎞️</div>
                <p>No shows found. Try a different filter or <a href="create.php" style="color:var(--accent)">add one</a>!</p>
            </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Genre</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Episodes</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <?php
                    $pct = ($row['total_episodes'] > 0)
                        ? min(100, round(($row['current_episode'] / $row['total_episodes']) * 100))
                        : 0;
                    $done = $row['current_episode'] >= $row['total_episodes'] && $row['total_episodes'] > 0;
                    $statusClass = str_replace(' ', '', $row['status'] == 'Plan to Watch' ? 'Plan' : $row['status']);
                ?>
                <tr>
                    <td style="color:var(--muted); font-size:0.82rem;"><?php echo $i++; ?></td>

                    <td class="title-cell">
                        <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                        <?php if ($row['notes']): ?>
                        <small><?php echo htmlspecialchars(mb_strimwidth($row['notes'], 0, 50, '…')); ?></small>
                        <?php endif; ?>
                    </td>

                    <td><span class="genre-tag"><?php echo htmlspecialchars($row['genre']); ?></span></td>

                    <td style="color:var(--muted); font-size:0.85rem;"><?php echo $row['type']; ?></td>

                    <td>
                        <span class="badge badge-<?php echo $statusClass; ?>"><?php echo $row['status']; ?></span>
                    </td>

                    <td>
                        <?php if ($row['type'] !== 'Movie'): ?>
                        <div class="ep-counter">
                            <a class="ep-btn" href="increment.php?id=<?php echo $row['id']; ?>" title="Add episode">＋</a>
                            <span><?php echo $row['current_episode']; ?> / <?php echo $row['total_episodes'] > 0 ? $row['total_episodes'] : '?'; ?></span>
                            <?php if ($row['total_episodes'] > 0): ?>
                            <div class="prog-bar"><div class="prog-fill <?php echo $done ? 'done' : ''; ?>" style="width:<?php echo $pct; ?>%"></div></div>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <span style="color:var(--muted); font-size:0.82rem;">—</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($row['rating']): ?>
                        <span class="stars"><?php echo str_repeat('★', $row['rating']) . str_repeat('☆', 10 - $row['rating']); ?></span>
                        <small style="color:var(--muted); margin-left:4px;"><?php echo $row['rating']; ?>/10</small>
                        <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="actions">
                            <a class="btn-icon edit" href="edit.php?id=<?php echo $row['id']; ?>" title="Edit">✏️</a>
                            <a class="btn-icon delete" href="delete.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Are you sure you want to delete \'<?php echo htmlspecialchars(addslashes($row['title'])); ?>\'?')" title="Delete">🗑️</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

    </div><!-- .content -->

<?php include "views/partials/footer.php"; ?>