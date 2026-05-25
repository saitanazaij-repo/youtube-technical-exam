<?php

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class YouTubeApiClient
{
    private const BASE_URI = 'https://www.googleapis.com/youtube/v3/';

    private Client $http;

    public function __construct(private string $apiKey, ?Client $http = null)
    {
        $this->http = $http ?? new Client(['base_uri' => self::BASE_URI]);
    }

    public function fetchChannel(string $channelId): array
    {
        $response = $this->request('channels', [
            'part' => 'snippet,contentDetails',
            'id' => $channelId,
        ]);

        if (empty($response['items'][0])) {
            throw new InvalidArgumentException('Invalid or non-existent channel.');
        }

        $item = $response['items'][0];
        $snippet = $item['snippet'];

        return [
            'youtube_channel_id' => $channelId,
            'title' => $snippet['title'],
            'description' => $snippet['description'] ?? '',
            'thumbnail_url' => $snippet['thumbnails']['default']['url'] ?? '',
            'uploads_playlist_id' => $item['contentDetails']['relatedPlaylists']['uploads'],
        ];
    }

    public function fetchPlaylistVideos(string $playlistId, int $maxResults = 100): array
    {
        $videos = [];
        $pageToken = null;

        do {
            $query = [
                'part' => 'snippet',
                'playlistId' => $playlistId,
                'maxResults' => 50,
            ];

            if ($pageToken) {
                $query['pageToken'] = $pageToken;
            }

            $response = $this->request('playlistItems', $query);

            foreach ($response['items'] ?? [] as $item) {
                $snippet = $item['snippet'];

                $videos[] = [
                    'youtube_video_id' => $snippet['resourceId']['videoId'],
                    'title' => $snippet['title'],
                    'description' => $snippet['description'] ?? '',
                    'thumbnail' => $snippet['thumbnails']['default']['url'] ?? '',
                    'published_at' => $snippet['publishedAt'],
                ];

                if (count($videos) >= $maxResults) {
                    return $videos;
                }
            }

            $pageToken = $response['nextPageToken'] ?? null;
        } while ($pageToken);

        return $videos;
    }

    private function request(string $resource, array $query): array
    {
        $query['key'] = $this->apiKey;

        try {
            $response = $this->http->get($resource, ['query' => $query]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('YouTube API request failed: ' . $e->getMessage(), 0, $e);
        }

        $data = json_decode($response->getBody()->getContents(), true);

        if (!is_array($data)) {
            throw new RuntimeException('Invalid response from YouTube API.');
        }

        if (isset($data['error'])) {
            $message = $data['error']['message'] ?? 'Unknown API error';
            throw new RuntimeException('YouTube API error: ' . $message);
        }

        return $data;
    }
}
