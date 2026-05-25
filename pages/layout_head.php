<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Dashboard') ?></title>
    <link rel="stylesheet" href="css/app.css">
</head>
<body>

<header class="app-header">
    <div class="app-header__inner">
        <h1><?= htmlspecialchars($page_heading ?? 'Dashboard') ?></h1>
        <div class="app-header__user">
            Welcome, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></strong>
            <a class="btn-logout" href="../logout.php">Logout</a>
        </div>
    </div>
</header>

<main class="app-main">
