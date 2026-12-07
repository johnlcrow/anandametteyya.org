<?php
$current = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';
$nav = [
    '/'      => 'Home',
    '/about' => 'About',
];
?>
<header class="site-header">
    <div class="container">
        <a class="site-title" href="/"><?= e(config('app.name')) ?></a>
        <nav aria-label="Main">
            <ul class="site-nav">
                <?php foreach ($nav as $href => $label): ?>
                    <li>
                        <a href="<?= e($href) ?>"<?= $current === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
