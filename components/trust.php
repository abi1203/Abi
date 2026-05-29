<?php $trust = content('trust'); ?>
<section class="section" id="trust">
    <div class="container">
        <?php section_header('Trust', $trust['title'], $trust['subtitle']); ?>

        <div class="grid grid-trust">
            <?php foreach ($trust['items'] as $i => $t): ?>
                <article class="card card-trust reveal" style="--reveal-delay: <?= 50 * $i ?>ms">
                    <h3 class="trust-title"><?= e($t['title']) ?></h3>
                    <p class="card-detail"><?= e($t['detail']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
