<?php /** @var array $page */ ?>
<article class="container">
    <h1><?= e($page['title']) ?></h1>
    <?php if (!empty($page['summary'])): ?>
        <p class="lede"><?= e($page['summary']) ?></p>
    <?php endif; ?>

    <div class="prose">
        <?php // Body is stored as trusted HTML written by site editors. ?>
        <?= $page['body'] ?>
    </div>

    <p class="meta">
        Last updated
        <time datetime="<?= e(date('Y-m-d', strtotime($page['updated_at']))) ?>">
            <?= e(date('j F Y', strtotime($page['updated_at']))) ?>
        </time>
    </p>
</article>
