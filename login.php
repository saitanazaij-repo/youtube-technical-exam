<?php

require_once 'vendor/autoload.php';
require_once 'config/core.php';
require_once 'services/authservice.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$client = AuthService::getGoogleClient();
$loginUrl = $client->createAuthUrl();

$page_title = 'Login — YouTube Technical Exam';
require_once 'layout_head.php';
?>

<main class="login-page">
    <div class="login-card">
        <h1>YouTube Technical Exam</h1>
        <p>Sign in with your Google account to continue.</p>
        <a href="<?= htmlspecialchars($loginUrl) ?>" class="btn-google">
            <i class="fa-brands fa-google"></i>
            Login with Google
        </a>
    </div>
</main>

<?php require_once 'layout_footer.php'; ?>
