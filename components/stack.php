<?php $stack = content('stack'); ?>
<section class="section section-muted" id="stack">
    <div class="container">
        <?php section_header('Tech stack', $stack['title'], $stack['subtitle']); ?>

        <div class="stack-groups">
            <?php foreach ($stack['groups'] as $groupName => $items): ?>
                <div class="stack-group reveal">
                    <h3 class="stack-group-title"><?= e($groupName) ?></h3>
                    <ul class="stack-list">
                        <?php foreach ($items as $tech): ?>
                            <li class="stack-chip"><?= e($tech['name']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
