<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';

$profile = content('profile');
$hero    = content('hero');

$pageTitle       = $profile['name'] . ' — Freelance Web Developer & Digital Marketer';
$pageDescription = $hero['subhead'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="dark light">

    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e($profile['name']) ?>">
    <meta name="robots" content="index,follow">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="assets/css/style.css">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var theme = saved || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Person",
      "name": <?= json_encode($profile['name']) ?>,
      "jobTitle": <?= json_encode($profile['role']) ?>,
      "email": <?= json_encode('mailto:' . $profile['email']) ?>,
      "url": <?= json_encode($profile['linkedin']) ?>,
      "description": <?= json_encode($pageDescription) ?>
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <?php component('header'); ?>

    <main id="main">
        <?php component('hero'); ?>
        <?php component('impact'); ?>
        <?php component('stack'); ?>
        <?php component('projects'); ?>
        <?php component('services'); ?>
        <?php component('trust'); ?>
        <?php component('process'); ?>
        <?php if (content('features.testimonials', true)): ?>
            <?php component('testimonials'); ?>
        <?php endif; ?>
        <?php component('contact'); ?>
    </main>

    <?php component('footer'); ?>

    <script src="assets/js/main.js" defer></script>
</body>
</html>
