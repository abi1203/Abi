<?php $impact = content('impact'); ?>
<section class="section" id="impact">
    <div class="container">
        <?php section_header('Business impact', $impact['title'], $impact['subtitle']); ?>

        <div class="grid grid-impact">
            <?php foreach ($impact['items'] as $i => $item): ?>
                <article class="card card-impact reveal" style="--reveal-delay: <?= 60 * $i ?>ms">
                    <p class="impact-metric"><?= e($item['metric']) ?></p>
                    <h3 class="impact-label"><?= e($item['label']) ?></h3>
                    <p class="card-detail"><?= e($item['detail']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
