<?php

require_once '../vendor/autoload.php';
require_once '../config/database.php';
require_once '../config/core.php';
require_once '../services/AuthService.php';
include_once '../objects/user.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);


$client = AuthService::getGoogleClient();

if (!isset($_GET['code'])) {
    die("Invalid OAuth request");
}

try {

    // 1. Exchange authorization code for access token
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
        die("OAuth Error: " . $token['error']);
    }

    $client->setAccessToken($token);

    // 2. Get user profile info
    $googleService = new Google_Service_Oauth2($client);
    $userInfo = $googleService->userinfo->get();

    $user->google_id = $userInfo->id;
    $user->name = $userInfo->name;
    $user->email = $userInfo->email;
    $user->profile_picture = $userInfo->picture;

    if (!$user->getUserByGoogleId($userInfo->id)) {
        $user->createUser();
    }


    $_SESSION['user_id'] = $user->google_id;
    $_SESSION['user_name'] = $user->name;
    $_SESSION['user_email'] = $user->email;
    $_SESSION['user_profile_picture'] = $user->profile_picture;

    // 6. Redirect to dashboard
    header("Location: ../pages/dashboard.php");
    exit;

} catch (Exception $e) {
    die("Authentication failed: " . $e->getMessage());
}