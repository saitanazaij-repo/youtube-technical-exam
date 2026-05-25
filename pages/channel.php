<?php

require_once '../config/core.php';
require_once '../config/database.php';
include_once '../objects/channel.php';
include_once '../objects/video.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$channelId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($channelId < 1) {
    die("Channel ID missing");
}

$database = new Database();
$db = $database->getConnection();
$channelModel = new Channel($db);
$videoModel = new Video($db);

$channel = $channelModel->getChannelById($channelId);

if (!$channel) {
    die("Channel not found");
}

$limit = 20;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$videos = $videoModel->getVideosByChannelId($channelId, $limit, $offset);
$totalVideos = $videoModel->countByChannelId($channelId);
$totalPages = $totalVideos > 0 ? (int) ceil($totalVideos / $limit) : 1;

$page_title = $channel['title'] . ' — YouTube Technical Exam';
$page_heading = $channel['title'];
require_once 'layout_head.php';

?>

<a href="dashboard.php" class="back-link">← Back to dashboard</a>

<section class="section">
    <div class="channel-hero">
        <?php if (!empty($channel['thumbnail_url'])): ?>
            <img
                class="channel-hero__avatar"
                src="<?= htmlspecialchars($channel['thumbnail_url']) ?>"
                alt=""
            >
        <?php endif; ?>
        <div>
            <h2 class="channel-hero__title"><?= htmlspecialchars($channel['title']) ?></h2>
            <?php if (!empty($channel['description'])): ?>
                <p class="channel-hero__desc"><?= nl2br(htmlspecialchars($channel['description'])) ?></p>
            <?php endif; ?>
            <p class="channel-hero__meta">YouTube ID: <?= htmlspecialchars($channel['youtube_channel_id']) ?></p>
        </div>
    </div>
</section>

<section class="section">
    <h2 class="section__title">Videos (<?= $totalVideos ?>)</h2>

    <?php if (empty($videos)): ?>
        <div class="empty-state">
            <p>No videos found for this channel.</p>
        </div>
    <?php else: ?>

    <div class="video-grid">
        <?php foreach ($videos as $video): ?>
            <article class="video-card">
                <?php if (!empty($video['thumbnail'])): ?>
                    <img
                        class="video-card__thumb"
                        src="<?= htmlspecialchars($video['thumbnail']) ?>"
                        alt="<?= htmlspecialchars($video['title']) ?>"
                    >
                <?php else: ?>
                    <div class="video-card__thumb" aria-hidden="true"></div>
                <?php endif; ?>
                <div class="video-card__body">
                    <h3 class="video-card__title"><?= htmlspecialchars($video['title']) ?></h3>
                    <time class="video-card__date"><?= htmlspecialchars($video['published_at'] ?? '') ?></time>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Video pages">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="is-active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?id=<?= $channelId ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>

    <?php endif; ?>
</section>

<?php require_once 'layout_foot.php'; ?>
