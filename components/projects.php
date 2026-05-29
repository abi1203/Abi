<?php $projects = content('projects'); ?>
<section class="section" id="work">
    <div class="container">
        <?php section_header('Featured work', $projects['title'], $projects['subtitle']); ?>

        <div class="grid grid-projects">
            <?php foreach ($projects['items'] as $i => $p): ?>
                <article class="card card-project reveal" style="--reveal-delay: <?= 80 * $i ?>ms">
                    <header class="project-head">
                        <span class="project-tag"><?= e($p['tag']) ?></span>
                        <h3 class="project-name"><?= e($p['name']) ?></h3>
                    </header>

                    <dl class="project-body">
                        <div>
                            <dt>Problem</dt>
                            <dd><?= e($p['problem']) ?></dd>
                        </div>
                        <div>
                            <dt>Solution</dt>
                            <dd><?= e($p['solution']) ?></dd>
                        </div>
                        <div>
                            <dt>Business result</dt>
                            <dd class="project-result"><?= e($p['result']) ?></dd>
                        </div>
                    </dl>

                    <ul class="project-tech">
                        <?php foreach ($p['tech'] as $t): ?>
                            <li><?= e($t) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <footer class="project-actions">
                        <?php if (!empty($p['demo']) && $p['demo'] !== '#'): ?>
                            <a class="btn btn-primary btn-sm" href="<?= e($p['demo']) ?>" target="_blank" rel="noopener">
                                Visit live site
                                <svg class="btn-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($p['repo']) && $p['repo'] !== '#'): ?>
                            <a class="btn btn-ghost btn-sm" href="<?= e($p['repo']) ?>" target="_blank" rel="noopener">GitHub</a>
                        <?php endif; ?>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
