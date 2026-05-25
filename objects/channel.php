<?php


class Channel {
    private $conn;
    private $table_name = "channels";

    public $id;
    public $youtube_channel_id;
    public $title;
    public $description;
    public $thumbnail_url;
    public $uploads_playlist_id;
    public $created_at;

    function __construct($db){
        $this->conn = $db;
    }

    function createChannel(){

        $query = "INSERT INTO " . $this->table_name . " 
                  SET
                      youtube_channel_id = :youtube_channel_id,
                      title = :title,
                      description = :description,
                      thumbnail_url = :thumbnail_url,
                      uploads_playlist_id = :uploads_playlist_id,
                      created_at = :created_at";
    
        $stmt = $this->conn->prepare($query);
    
        $stmt->bindParam(":youtube_channel_id", $this->youtube_channel_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":thumbnail_url", $this->thumbnail_url);
        $stmt->bindParam(":uploads_playlist_id", $this->uploads_playlist_id);
        $stmt->bindParam(":created_at", $this->created_at);
    
        return $stmt->execute();
    }

    function getChannelById($id){
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function getChannelByYoutubeChannelId($youtube_channel_id){

        $query = "SELECT * FROM " . $this->table_name . " WHERE youtube_channel_id = :youtube_channel_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":youtube_channel_id", $youtube_channel_id);
        $stmt->execute();   
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function getAllChannels(){
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    function channelExists(){
        $query = "SELECT * FROM " . $this->table_name . " WHERE youtube_channel_id = :youtube_channel_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":youtube_channel_id", $this->youtube_channel_id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
