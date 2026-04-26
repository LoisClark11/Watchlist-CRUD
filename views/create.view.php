<?php include "views/partials/header.php"; ?>
<?php include "views/partials/sidebar.php"; ?>

<div class="main">

    <div class="topbar">
        <h2>➕ Add New Show</h2>
    </div>

    <div class="content">
        <div class="form-card">

            <form method="POST">
                <div class="form-grid">

                    <div class="form-group full">
                        <label>Title</label>
                        <input type="text" name="title" placeholder="e.g. Attack on Titan" required>
                    </div>

                    <div class="form-group">
                        <label>Genre</label>
                        <input type="text" name="genre" placeholder="e.g. Action, Romance, Sci-Fi" required>
                    </div>

                    <div class="form-group">
                        <label>Type</label>
                        <select name="type">
                            <option>Anime</option>
                            <option>Series</option>
                            <option>Movie</option>
                            <option>Documentary</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option>Plan to Watch</option>
                            <option>Watching</option>
                            <option>Completed</option>
                            <option>Dropped</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Rating (1–10)</label>
                        <input type="number" name="rating" min="1" max="10" placeholder="Leave blank if not rated">
                    </div>

                    <div class="form-group">
                        <label>Current Episode</label>
                        <input type="number" name="current_episode" value="0" min="0">
                    </div>

                    <div class="form-group">
                        <label>Total Episodes</label>
                        <input type="number" name="total_episodes" value="0" min="0" placeholder="0 if unknown">
                    </div>

                    <div class="form-group full">
                        <label>Notes</label>
                        <textarea name="notes" placeholder="Quick thoughts, where you left off, etc."></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button name="submit" class="btn btn-primary">💾 Save Show</button>
                    <button type="button" class="btn btn-ghost" onclick="window.location.href='index.php'">Cancel</button>
                </div>
            </form>

        </div>
    </div>

<?php include "views/partials/footer.php"; ?>