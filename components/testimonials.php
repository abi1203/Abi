<?php $testimonials = content('testimonials'); ?>
<section class="section" id="testimonials">
    <div class="container">
        <?php section_header('Testimonials', $testimonials['title'], $testimonials['subtitle']); ?>

        <div class="grid grid-testimonials">
            <?php foreach ($testimonials['items'] as $i => $t): ?>
                <figure class="card card-testimonial reveal" style="--reveal-delay: <?= 80 * $i ?>ms">
                    <svg class="quote-mark" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 7h4v4H7c0 2 1 3 3 3v2c-3 0-5-2-5-5V7zm8 0h4v4h-4c0 2 1 3 3 3v2c-3 0-5-2-5-5V7z"/>
                    </svg>
                    <blockquote><?= e($t['quote']) ?></blockquote>
                    <figcaption>
                        <strong><?= e($t['name']) ?></strong>
                        <span><?= e($t['role']) ?></span>
                        <?php if (!empty($t['track'])): ?>
                            <span class="testimonial-track"><?= e($t['track']) ?></span>
                        <?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
