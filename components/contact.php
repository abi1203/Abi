<?php
$contact = content('contact');
$profile = content('profile');
?>
<section class="section section-contact" id="contact">
    <div class="container">
        <div class="contact-card reveal">
            <p class="eyebrow"><?= e($contact['eyebrow']) ?></p>
            <h2 class="contact-title"><?= e($contact['title']) ?></h2>
            <p class="contact-subtitle"><?= e($contact['subtitle']) ?></p>

            <div class="contact-cta-row">
                <a class="btn btn-primary btn-lg" href="<?= e($contact['cta']['href']) ?>">
                    <?= e($contact['cta']['label']) ?>
                    <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
                <?php if (!empty($profile['available'])): ?>
                    <span class="status-pill status-pill-lg">
                        <span class="status-dot" aria-hidden="true"></span>
                        Available for new projects
                    </span>
                <?php endif; ?>
            </div>

            <ul class="contact-channels">
                <?php foreach ($contact['channels'] as $ch): ?>
                    <li>
                        <a href="<?= e($ch['href']) ?>" target="_blank" rel="noopener">
                            <span class="channel-label"><?= e($ch['label']) ?></span>
                            <span class="channel-value"><?= e($ch['value']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
