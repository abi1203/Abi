<?php $nav = content('nav', []); $profile = content('profile', []); ?>
<header class="site-header" data-glass>
    <div class="container header-inner">
        <a class="brand" href="#top" aria-label="Back to top">
            <span class="brand-mark" aria-hidden="true"></span>
            <span class="brand-name"><?= e($profile['name']) ?></span>
        </a>

        <nav class="site-nav" aria-label="Primary">
            <ul>
                <?php foreach ($nav as $item): ?>
                    <?php if ($item['href'] === '#testimonials' && !content('features.testimonials', true)) continue; ?>
                    <li><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="header-actions">
            <?php if (!empty($profile['available'])): ?>
                <span class="status-pill" title="Currently accepting projects">
                    <span class="status-dot" aria-hidden="true"></span>
                    Available for work
                </span>
            <?php endif; ?>
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle color theme">
                <svg class="icon icon-sun"  viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                <svg class="icon icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>
            <a class="btn btn-primary btn-sm header-cta" href="#contact">Hire Me</a>
            <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
