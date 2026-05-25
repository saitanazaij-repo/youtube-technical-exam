<?php
class Video {


    private $table_name = "videos";
    private $conn;

    public $id;
    public $channel_id;
    public $youtube_video_id;
    public $title;
    public $description;
    public $thumbnail;
    public $published_at;

    function __construct($db){
        $this->conn = $db;
    }

    function createVideos(){

        $query = "INSERT INTO 
                " . $this->table_name . "
            SET channel_id = :channel_id,
                youtube_video_id = :youtube_video_id,
                title = :title,
                description = :description,
                thumbnail = :thumbnail,
                published_at = :published_at";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":channel_id", $this->channel_id);
        $stmt->bindParam(":youtube_video_id", $this->youtube_video_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":thumbnail", $this->thumbnail);
        $stmt->bindParam(":published_at", $this->published_at);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function videoExists(){
        $query = "SELECT id FROM " . $this->table_name . " WHERE youtube_video_id = :youtube_video_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":youtube_video_id", $this->youtube_video_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function getVideosByChannelId($channel_id, $limit, $offset){
        $query = "SELECT * FROM " . $this->table_name . "
                  WHERE channel_id = :channel_id
                  ORDER BY published_at DESC
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":channel_id", $channel_id, PDO::PARAM_INT);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function countByChannelId($channel_id){
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " WHERE channel_id = :channel_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":channel_id", $channel_id, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

}

?>
