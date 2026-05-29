<?php $process = content('process'); ?>
<section class="section section-muted" id="process">
    <div class="container">
        <?php section_header('Process', $process['title'], $process['subtitle']); ?>

        <ol class="process-list">
            <?php foreach ($process['steps'] as $i => $step): ?>
                <li class="process-step reveal" style="--reveal-delay: <?= 80 * $i ?>ms">
                    <span class="process-number"><?= e($step['step']) ?></span>
                    <div>
                        <h3 class="process-title"><?= e($step['title']) ?></h3>
                        <p class="card-detail"><?= e($step['detail']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
