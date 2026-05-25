<?php

require_once '../config/core.php';
require_once '../config/database.php';
include_once '../objects/channel.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$page_title = 'Dashboard — YouTube Technical Exam';
$page_heading = 'Dashboard';
require_once 'layout_head.php';

$database = new Database();
$db = $database->getConnection();
$channel = new Channel($db);
$channels = $channel->getAllChannels();

$syncSuccess = isset($_GET['success']) && $_GET['success'] === '1';

?>

<?php if ($syncSuccess): ?>
    <div class="alert alert--success">Channel synced successfully.</div>
<?php endif; ?>

<section class="section">
    <h2 class="section__title">Add YouTube Channel</h2>
    <p class="section__hint">Paste a YouTube channel ID (e.g. UC…) to fetch channel info and up to 100 videos.</p>

    <form method="POST" action="../actions/sync_channel.php" class="form-row">
        <input
            type="text"
            name="channel_id"
            class="form-input"
            placeholder="Enter Channel ID"
            required
        >
        <button type="submit" class="btn btn--primary">Sync Channel</button>
    </form>
</section>

<section class="section">
    <h2 class="section__title">Saved Channels</h2>

    <?php if (empty($channels)): ?>
        <div class="empty-state">
            <p>No channels yet. Add one above to get started.</p>
        </div>
    <?php else: ?>

    <div class="channel-grid">
        <?php foreach ($channels as $ch): ?>
            <article class="channel-card">
                <div class="channel-card__head">
                    <?php if (!empty($ch['thumbnail_url'])): ?>
                        <img
                            class="channel-card__avatar"
                            src="<?= htmlspecialchars($ch['thumbnail_url']) ?>"
                            alt=""
                        >
                    <?php else: ?>
                        <div class="channel-card__avatar channel-card__avatar--placeholder" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div>
                        <h3 class="channel-card__title"><?= htmlspecialchars($ch['title']) ?></h3>
                        <p class="channel-card__meta"><?= htmlspecialchars($ch['youtube_channel_id']) ?></p>
                    </div>
                </div>
                <div class="channel-card__footer">
                    <a href="channel.php?id=<?= (int) $ch['id'] ?>" class="btn btn--secondary">View Videos</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</section>

<?php require_once 'layout_foot.php'; ?>
