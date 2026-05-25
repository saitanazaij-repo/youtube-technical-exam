<?php

class ChannelSyncService
{
    public function __construct(
        private YouTubeApiClient $youtube,
        private Channel $channels,
        private Video $videos,
    ) {
    }

    public function sync(string $youtubeChannelId): int
    {
        $youtubeChannelId = trim($youtubeChannelId);

        if ($youtubeChannelId === '') {
            throw new InvalidArgumentException('Channel ID is required.');
        }

        $channelData = $this->youtube->fetchChannel($youtubeChannelId);
        $dbChannelId = $this->channels->findOrCreate($channelData);

        $playlistVideos = $this->youtube->fetchPlaylistVideos(
            $channelData['uploads_playlist_id']
        );

        foreach ($playlistVideos as $video) {
            $this->videos->saveIfNotExists($dbChannelId, $video);
        }

        return $dbChannelId;
    }
}
