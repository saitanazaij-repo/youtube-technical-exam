<?php

require_once __DIR__ . '/../vendor/autoload.php';

class AuthService {

    public static function getGoogleClient() {

        $client = new Google_Client();

        $client->setClientId($_ENV['GOOGLE_CLIENT_ID']);

        $client->setClientSecret(
            $_ENV['GOOGLE_CLIENT_SECRET']
        );

        $client->setRedirectUri(
            $_ENV['GOOGLE_REDIRECT_URI']
        );

        $client->addScope("email");
        $client->addScope("profile");

        return $client;
    }
}
?>