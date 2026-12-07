<?php
/** @var string $content */
/** @var string|null $title */
$siteName  = config('app.name');
$pageTitle = isset($title) && $title !== 'Home' ? $title . ' | ' . $siteName : $siteName;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <?php if (!empty($description)): ?>
        <meta name="description" content="<?= e($description) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <a class="skip-link" href="#main">Skip to main content</a>

    <?= \App\View::partial('header') ?>

    <main id="main" tabindex="-1">
        <?= $content ?>
    </main>

    <?= \App\View::partial('footer') ?>

    <script src="/assets/js/main.js" defer></script>
</body>
</html>
