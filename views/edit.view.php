<?php include "views/partials/header.php"; ?>
<?php include "views/partials/sidebar.php"; ?>

<div class="main">

    <div class="topbar">
        <h2>✏️ Edit Show</h2>
    </div>

    <div class="content">
        <div class="form-card">

            <form method="POST">
                <div class="form-grid">

                    <div class="form-group full">
                        <label>Title</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Genre</label>
                        <input type="text" name="genre" value="<?php echo htmlspecialchars($row['genre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Type</label>
                        <select name="type">
                            <?php foreach(['Anime','Series','Movie','Documentary'] as $t): ?>
                            <option <?php echo $row['type'] == $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <?php foreach(['Plan to Watch','Watching','Completed','Dropped'] as $s): ?>
                            <option <?php echo $row['status'] == $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Rating (1–10)</label>
                        <input type="number" name="rating" min="1" max="10" value="<?php echo $row['rating']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Current Episode</label>
                        <input type="number" name="current_episode" min="0" value="<?php echo $row['current_episode']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Total Episodes</label>
                        <input type="number" name="total_episodes" min="0" value="<?php echo $row['total_episodes']; ?>">
                    </div>

                    <div class="form-group full">
                        <label>Notes</label>
                        <textarea name="notes"><?php echo htmlspecialchars($row['notes']); ?></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button name="update" class="btn btn-primary">💾 Update Show</button>
                    <button type="button" class="btn btn-ghost" onclick="window.location.href='index.php'">Cancel</button>
                </div>
            </form>

        </div>
    </div>

<?php include "views/partials/footer.php"; ?>