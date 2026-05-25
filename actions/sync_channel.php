<?php

require_once '../vendor/autoload.php';
require_once '../config/database.php';
require_once '../config/core.php';
include_once '../objects/channel.php';
include_once '../objects/video.php';

$database = new Database();
$db = $database->getConnection();
$channel = new Channel($db);
$video = new Video($db);

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$channelId = $_POST['channel_id'] ?? null;

if (!$channelId) {
    die("Channel ID is required");
}

$apiKey = $_ENV['YOUTUBE_API_KEY'];

$url = "https://www.googleapis.com/youtube/v3/channels?part=snippet,contentDetails&id={$channelId}&key={$apiKey}";

$response = json_decode(file_get_contents($url), true);

if (empty($response['items'])) {
    die("Invalid or non-existent channel");
}

$data = $response['items'][0];

$channel->title = $data['snippet']['title'];
$channel->description = $data['snippet']['description'];
$channel->thumbnail_url = $data['snippet']['thumbnails']['default']['url'] ?? '';
$channel->uploads_playlist_id = $data['contentDetails']['relatedPlaylists']['uploads'];
$channel->youtube_channel_id = $channelId;

$uploadsPlaylist = $data['contentDetails']['relatedPlaylists']['uploads'];

// CHECK IF CHANNEL EXISTS — videos.channel_id must be channels.id (FK)
$channel_id_existing = $channel->channelExists();

if ($channel_id_existing) {
    $dbChannelId = (int) $channel_id_existing['id'];
} else {
    $channel->uploads_playlist_id = $uploadsPlaylist;
    $channel->created_at = date('Y-m-d H:i:s');

    if (!$channel->createChannel()) {
        die('Failed to save channel');
    }

    $dbChannelId = (int) $db->lastInsertId();
}


// STEP 3: FETCH VIDEOS (MAX 100)
$videos = [];
$pageToken = null;

do {

    $videoUrl = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&playlistId={$uploadsPlaylist}&maxResults=50&pageToken={$pageToken}&key={$apiKey}";

    $videoData = json_decode(file_get_contents($videoUrl), true);

    if (empty($videoData['items'])) {
        break;
    }

    foreach ($videoData['items'] as $item) {

        $snippet = $item['snippet'];

        $videos[] = [
            'video_id' => $snippet['resourceId']['videoId'],
            'title' => $snippet['title'],
            'description' => $snippet['description'],
            'thumbnail' => $snippet['thumbnails']['default']['url'] ?? '',
            'published_at' => $snippet['publishedAt']
        ];
    }

    $pageToken = $videoData['nextPageToken'] ?? null;

} while ($pageToken && count($videos) < 100);


// STEP 4: SAVE VIDEOS (NO DUPLICATES)
foreach ($videos as $row) {
    $video->channel_id = $dbChannelId;
    $video->youtube_video_id = $row['video_id'];
    $video->title = $row['title'];
    $video->description = $row['description'];
    $video->thumbnail = $row['thumbnail'];
    $video->published_at = $row['published_at'];

    if ($video->videoExists()) {
        continue;
    }

    $video->createVideos();
}

// STEP 5: REDIRECT BACK
header("Location: ../pages/dashboard.php?success=1");


exit;
