<?php $services = content('services'); ?>
<section class="section section-muted" id="services">
    <div class="container">
        <?php section_header('Freelance services', $services['title'], $services['subtitle']); ?>

        <div class="tracks">
            <?php foreach ($services['tracks'] as $ti => $track): ?>
                <section class="track reveal" style="--reveal-delay: <?= 80 * $ti ?>ms" aria-labelledby="track-<?= $ti ?>">
                    <header class="track-header">
                        <span class="track-index">0<?= $ti + 1 ?></span>
                        <div>
                            <h3 class="track-name" id="track-<?= $ti ?>"><?= e($track['name']) ?></h3>
                            <p class="track-tagline"><?= e($track['tagline']) ?></p>
                        </div>
                    </header>

                    <div class="grid grid-services">
                        <?php foreach ($track['items'] as $i => $s): ?>
                            <article class="card card-service">
                                <h4 class="service-title"><?= e($s['title']) ?></h4>
                                <p class="card-detail"><?= e($s['detail']) ?></p>
                                <p class="service-deliver"><?= e($s['deliver']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</section>
