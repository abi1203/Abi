<?php
$hero    = content('hero');
$profile = content('profile');
?>
<section class="hero" id="top">
    <div class="hero-bg" aria-hidden="true">
        <div class="hero-orb hero-orb-a"></div>
        <div class="hero-orb hero-orb-b"></div>
        <div class="hero-grid"></div>
    </div>

    <div class="container hero-inner">
        <p class="eyebrow reveal"><?= e($hero['eyebrow']) ?></p>

        <h1 class="hero-headline reveal" style="--reveal-delay: 60ms">
            <?= e($hero['headline']) ?>
        </h1>

        <p class="hero-subhead reveal" style="--reveal-delay: 120ms">
            <?= e($hero['subhead']) ?>
        </p>

        <div class="hero-ctas reveal" style="--reveal-delay: 180ms">
            <a class="btn btn-primary" href="<?= e($hero['primaryCta']['href']) ?>">
                <?= e($hero['primaryCta']['label']) ?>
                <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
            <a class="btn btn-ghost" href="<?= e($hero['secondaryCta']['href']) ?>">
                <?= e($hero['secondaryCta']['label']) ?>
            </a>
        </div>

        <dl class="hero-metrics reveal" style="--reveal-delay: 260ms">
            <?php foreach ($hero['metrics'] as $m): ?>
                <div class="metric">
                    <dt class="metric-value"><?= e($m['value']) ?></dt>
                    <dd class="metric-label"><?= e($m['label']) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>

        <p class="hero-meta reveal" style="--reveal-delay: 320ms">
            <span><?= e($profile['location']) ?></span>
            <span class="dot" aria-hidden="true">·</span>
            <span><?= e($profile['response']) ?></span>
        </p>
    </div>
</section>
